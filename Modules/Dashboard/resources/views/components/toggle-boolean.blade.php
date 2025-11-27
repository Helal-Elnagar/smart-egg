@props([
    'model' => null,
    'url' => '',
    'field' => 'is_active',
    'openValue' => 1,
])

<style>
    .toggle-switch {
        position: relative;
        display: inline-block;
        width: 44px;
        height: 18px;
    }

    .toggle-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .toggle-slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        -webkit-transition: .4s;
        transition: .4s;
        border-radius: 34px;
    }

    .toggle-slider:before {
        position: absolute;
        content: "";
        height: 10px;
        width: 10px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        -webkit-transition: .4s;
        transition: .4s;
        border-radius: 50%;
    }

    .toggle-switch input:checked + .toggle-slider {
        background-color: rgb(100, 189, 99);
    }

    .toggle-switch input:focus + .toggle-slider {
        box-shadow: 0 0 1px #2196F3;
    }

    .toggle-switch input:checked + .toggle-slider:before {
        -webkit-transform: translateX(26px);
        -ms-transform: translateX(26px);
        transform: translateX(26px);
    }

    .toggle-switch input:disabled + .toggle-slider {
        opacity: 0.5;
        cursor: not-allowed;
    }
</style>

<label class="toggle-switch">
    <input
        type="checkbox"
        onchange="toggleBoolean(this, '{{ $url }}')"
        {{ $model && $model->$field == $openValue ? 'checked' : '' }}
    />
    <span class="toggle-slider"></span>
</label>

