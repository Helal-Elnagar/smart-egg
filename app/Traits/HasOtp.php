<?php

namespace App\Traits;

use App\Models\Otp;
use App\Notifications\SendOtp;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Support\Facades\RateLimiter;

trait HasOtp
{
    /**
     * Get default OTP expiration time in minutes.
     * Override this method in your model to customize.
     */
    private $otpExpirationMinutes = 5;

    /**
     * Get default maximum attempts allowed.
     * Override this method in your model to customize.
     */
    protected $otpMaxAttempts = 3;

    /**
     * Get default wait time in minutes after attempts exhausted.
     * Override this method in your model to customize.
     */
    private $otpResendWaitMinutes = 1;

    /**
     * Get OTP code length (number of digits).
     * Override this method in your model to customize.
     */
    private $otpCodeLength = 5;

    /**
     * Get default country code.
     * Override this method in your model to customize.
     */
    private $otpCountryCode = '+966';

    /**
     * Get the OTP for this model (morphOne relationship).
     */
    public function otp(): MorphOne
    {
        return $this->morphOne(Otp::class, 'otpable');
    }

    /**
     * Delete the current OTP for this model.
     */
    public function deleteOtp(): void
    {
        $this->otp()->delete();
    }

    /**
     * Generate a new OTP code.
     * Override this method to customize OTP generation logic.
     */
    protected function generateOtpCode(?int $length = null): string
    {
        if (env('APP_ENV') == 'local') {
            return '12345';
        }

        $length = $length ?? $this->otpCodeLength;
        $min = (int) str_pad('1', $length, '0');
        $max = (int) str_pad('9', $length, '9');

        return (string) random_int($min, $max);
    }

    /**
     * Create a new OTP record.
     * Override this method to customize OTP creation logic.
     */
    protected function createOtpRecord(array $attributes): Otp
    {
        return $this->otp()->create($attributes);
    }

    /**
     * Generate and send OTP for this model.
     * Used when user registers for the first time.
     *
     * @param  int|null  $expirationMinutes  OTP expiration time in minutes (uses default if null)
     * @param  int|null  $maxAttempts  Maximum attempts allowed (uses default if null)
     *
     * @throws \Exception
     */
    public function generateAndSendOtp(?int $expirationMinutes = null, ?int $maxAttempts = null): Otp
    {
        $this->checkDailyLimit();

        $expirationMinutes = $expirationMinutes ?? $this->otpExpirationMinutes;
        $maxAttempts = $maxAttempts ?? $this->otpMaxAttempts;

        // Delete old OTP if exists
        $this->deleteExistingOtp();

        // Generate new OTP code
        $otpCode = $this->generateOtpCode();

        // Create new OTP
        $otp = $this->createOtpRecord([
            'otp' => $otpCode,
            'attempts' => $maxAttempts,
            'expired_at' => now()->addMinutes($expirationMinutes),
            // 'user_id' => $this->getUserIdForOtp(),
        ]);

        // Send notification
        $this->sendOtpNotification($otp);
        $this->incrementDailyLimit();

        return $otp;
    }

    /**
     * Check if OTP is expired.
     */
    protected function isOtpExpired(Otp $otp): bool
    {
        return $otp->expired_at && $otp->expired_at->isPast();
    }

    /**
     * Check if wait period has passed for exhausted attempts.
     */
    protected function hasWaitPeriodPassed(Otp $otp, int $waitMinutes): bool
    {
        if (! $otp->attempts_finished_at) {
            return false;
        }

        $waitUntil = $otp->attempts_finished_at->copy()->addMinutes($waitMinutes);

        return now()->isAfter($waitUntil);
    }

    /**
     * Get remaining wait time in seconds.
     */
    protected function getRemainingWaitSeconds(Otp $otp, int $waitMinutes): int
    {
        if (! $otp->attempts_finished_at) {
            return 0;
        }

        $waitUntil = $otp->attempts_finished_at->copy()->addMinutes($waitMinutes);

        if (now()->isAfter($waitUntil)) {
            return 0;
        }

        return max(0, now()->diffInSeconds($waitUntil));
    }

    /**
     * Set attempts_finished_at timestamp.
     */
    protected function setAttemptsFinishedAt(Otp $otp): void
    {
        if (! $otp->attempts_finished_at) {
            $otp->update([
                'attempts_finished_at' => now(),
            ]);
        }
    }

    /**
     * Get wait period error message.
     * Override this method to customize error message.
     */
    protected function getWaitPeriodErrorMessage(int $waitSeconds): string
    {
        return "You cannot resend OTP. Attempts exhausted. Please wait {$waitSeconds} seconds before requesting a new OTP.";
    }

    /**
     * Delete existing OTP if it exists.
     */
    protected function deleteExistingOtp(): void
    {
        $existingOtp = $this->otp;
        if ($existingOtp) {
            $existingOtp->delete();
        }
    }

    /**
     * Handle resend when attempts are exhausted (attempts == 0).
     */
    protected function handleExhaustedAttempts(Otp $otp, ?int $expirationMinutes = null, ?int $maxAttempts = null, ?int $resendWaitMinutes = null): Otp
    {
        $resendWaitMinutes = $resendWaitMinutes ?? $this->otpResendWaitMinutes;

        $this->setAttemptsFinishedAt($otp);

        if (! $this->hasWaitPeriodPassed($otp, $resendWaitMinutes)) {
            $waitSeconds = $this->getRemainingWaitSeconds($otp, $resendWaitMinutes);
            throw new \Exception($this->getWaitPeriodErrorMessage($waitSeconds));
        }

        $otp->delete();

        return $this->generateAndSendOtp($expirationMinutes, $maxAttempts);
    }

    /**
     * Handle resend when attempts > 0 (decrement and resend).
     */
    protected function handleResendWithAttempts(Otp $otp, ?int $expirationMinutes = null, ?int $maxAttempts = null, ?int $resendWaitMinutes = null): Otp
    {
        $resendWaitMinutes = $resendWaitMinutes ?? $this->otpResendWaitMinutes;

        $this->checkDailyLimit();
        // Decrement attempts
        $otp->decrement('attempts');

        // If attempts becomes 0 after decrement, handle exhausted attempts
        if ($otp->attempts == 0) {
            return $this->handleExhaustedAttempts($otp, $expirationMinutes, $maxAttempts, $resendWaitMinutes);
        }

        // Resend the existing old OTP
        $this->sendOtpNotification($otp);
        $this->incrementDailyLimit();

        return $otp->fresh();
    }

    /**
     * Resend OTP logic:
     * - If no OTP exists: generate new one
     * - If attempts > 0: resend existing OTP and decrement attempts
     * - If attempts becomes 0 after decrement: check wait period and generate new one if allowed
     * - If attempts == 0: check wait period and generate new one if allowed
     * - Check if OTP is expired: if expired, delete and generate new one
     *
     * @param  int|null  $expirationMinutes  OTP expiration time in minutes (uses default if null)
     * @param  int|null  $maxAttempts  Maximum attempts allowed (uses default if null)
     * @param  int|null  $resendWaitMinutes  Wait time in minutes after attempts exhausted (uses default if null)
     *
     * @throws \Exception
     */
    public function resendOtp(?int $expirationMinutes = null, ?int $maxAttempts = null, ?int $resendWaitMinutes = null): Otp
    {
        $existingOtp = $this->otp;

        // If no OTP exists, generate new one
        if (! $existingOtp) {
            return $this->generateAndSendOtp($expirationMinutes, $maxAttempts);
        }

        // Check if OTP is expired - if expired, delete and generate new one
        if ($this->isOtpExpired($existingOtp)) {
            $existingOtp->delete();

            return $this->generateAndSendOtp($expirationMinutes, $maxAttempts);
        }

        // If attempts == 0, check wait period before allowing new OTP
        if ($existingOtp->attempts == 0) {
            return $this->handleExhaustedAttempts($existingOtp, $expirationMinutes, $maxAttempts, $resendWaitMinutes);
        }

        // If old OTP exists AND attempts > 0 AND not expired: decrement attempts and resend old OTP
        if ($existingOtp->attempts > 0) {
            return $this->handleResendWithAttempts($existingOtp, $expirationMinutes, $maxAttempts, $resendWaitMinutes);
        }

        // Fallback: should not reach here
        throw new \Exception('Unable to resend OTP. Please request a new OTP.');
    }

    /**
     * Verify OTP code.
     * - Checks if OTP exists
     * - Checks if OTP is expired
     * - Checks if attempts are exhausted
     * - Validates OTP code
     * - Decrements attempts on failed verification
     * - Sets attempts_finished_at when attempts reach 0
     *
     * @param  string  $otpCode  The OTP code to verify
     *
     * @throws \Exception
     */
    public function verifyOtp(string $otpCode): bool
    {
        if (mb_strlen($otpCode) !== 5) {
            $this->throwOtpError(__('OTP contains 5 digits'));
        }

        $otp = $this->otp;

        // Check if OTP exists
        if (! $otp) {
            $this->throwOtpError(__('No OTP found. Please request a new OTP.'));
        }

        // Check if attempts are exhausted
        if ($otp->attempts <= 0) {
            $this->setAttemptsFinishedAt($otp);
            $this->throwOtpError(__('OTP attempts exhausted. Please request a new OTP.'));
        }

        // Check if OTP is expired
        if ($this->isOtpExpired($otp)) {
            $this->throwOtpError(__('OTP has expired. Please request a new OTP.'));
        }

        // Check if OTP code matches
        if ($otp->otp !== $otpCode) {
            // Decrement attempts on failed verification
            $otp->decrement('attempts');

            // If attempts becomes 0 after decrement, set attempts_finished_at
            if ($otp->attempts == 0) {
                $this->setAttemptsFinishedAt($otp);
                $this->throwOtpError(__('Invalid OTP code. Attempts exhausted. Please request a new OTP.'));
            }

            // Get remaining attempts
            $remainingAttempts = $otp->attempts;
            $this->throwOtpError(__('Invalid OTP code'));
        }

        // OTP code matches - verification successful
        // Decrement attempts on successful verification
        $otp->decrement('attempts');

        // If attempts was 1 and now is 0, set attempts_finished_at
        if ($otp->attempts == 0) {
            $this->setAttemptsFinishedAt($otp);
        }

        return true;
    }

    public function verifyAndMarkOtp(string $otpCode): bool
    {
        $isValid = $this->verifyOtp($otpCode);

        if ($isValid) {
            $otp = $this->otp;
            if ($otp) {
                $otp->update(['verified_at' => now()]);
            }
        }

        return $isValid;
    }

    public function isOtpVerified(): bool
    {
        $otp = $this->otp;

        return $otp && $otp->verified_at !== null;
    }

    /**
     * Verify OTP and delete it after successful verification.
     * Use this method when you want to automatically clean up the OTP after verification.
     *
     * @param  string  $otpCode  The OTP code to verify
     *
     * @throws \Exception
     */
    public function verifyAndDeleteOtp(string $otpCode): bool
    {
        $isValid = $this->verifyOtp($otpCode);

        if ($isValid) {
            $otp = $this->otp;
            if ($otp) {
                $otp->delete();
            }
        }

        return $isValid;
    }

    /**
     * Check if OTP code is valid without decrementing attempts.
     * Useful for checking OTP validity before verification.
     *
     * @param  string  $otpCode  The OTP code to check
     */
    public function isValidOtp(string $otpCode): bool
    {
        $otp = $this->otp;

        if (! $otp) {
            return false;
        }

        return $otp->otp === $otpCode
            && ! $this->isOtpExpired($otp)
            && $otp->attempts > 0;
    }

    /**
     * Get the phone column name for this model.
     * Override this method if your model uses a different column name.
     */
    protected function getPhoneColumnName(): string
    {
        return 'phone';
    }

    /**
     * Get the country code column name for this model.
     * Override this method if your model uses a different column name.
     */
    protected function getCountryCodeColumnName(): string
    {
        return 'country_code';
    }

    /**
     * Get the phone number value for OTP notification.
     * Override this method to customize how phone is retrieved.
     */
    protected function getPhoneForOtp(): ?string
    {
        $phoneColumn = $this->getPhoneColumnName();

        return $this->{$phoneColumn} ?? null;
    }

    /**
     * Get the country code value for OTP notification.
     * Override this method to customize how country code is retrieved.
     */
    protected function getCountryCodeForOtp(): string
    {
        $countryCodeColumn = $this->getCountryCodeColumnName();
        $defaultCountryCode = $this->otpCountryCode;

        return $this->{$countryCodeColumn} ?? $defaultCountryCode;
    }

    /**
     * Send OTP notification.
     * Override this method in your model to customize notification behavior.
     *
     * @param  Otp  $otp  The OTP instance
     */
    protected function sendOtpNotification(Otp $otp): void
    {
        if (method_exists($this, 'notify')) {
            $phone = $this->getPhoneForOtp();
            $countryCode = $this->getCountryCodeForOtp();

            $this->notify(new SendOtp($otp, $phone, $countryCode));
        }
    }

    /**
     * Get user ID for OTP (for backward compatibility).
     * Override this method if your model has a different user relationship.
     */
    protected function getUserIdForOtp(): ?int
    {
        // If this model is a User, return its ID
        if ($this instanceof \App\Models\User) {
            return $this->id;
        }

        // If model has user_id attribute
        if (isset($this->user_id)) {
            return $this->user_id;
        }

        // If model has user relationship
        if (method_exists($this, 'user') && $this->user) {
            return $this->user->id;
        }

        return null;
    }

    /**
     * Check daily OTP limit.
     */
    protected function checkDailyLimit(): void
    {
        $key = 'otp_daily_limit:'.get_class($this).':'.$this->getKey();

        if (RateLimiter::tooManyAttempts($key, 3)) {
            \Illuminate\Support\Facades\Log::warning('OTP daily resend limit exceeded', [
                'model' => get_class($this),
                'id' => $this->getKey(),
                'key' => $key,
            ]);
            $this->throwOtpError('تعديت الحد الأقصى اليومي لمحاولات إعادة الإرسال');
        }
    }

    /**
     * Throw OTP error in the expected JSON format.
     */
    protected function throwOtpError(string $message): void
    {
        throw new \Illuminate\Http\Exceptions\HttpResponseException(
            response()->json([
                'status' => 403,
                'data' => null,
                'message' => $message,
            ], 403)
        );
    }

    /**
     * Increment daily OTP limit.
     */
    protected function incrementDailyLimit(): void
    {
        $key = 'otp_daily_limit:'.get_class($this).':'.$this->getKey();
        RateLimiter::hit($key, 60 * 60 * 24);
    }
}
