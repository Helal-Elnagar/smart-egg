 <section class="contact" id="contact-sec">
      <div class="container">
        <div class="titles-parent">
          <h4 class="sub-title">اتصل بنا</h4>
          <h2
            class="general-title"
            data-aos="fade-down"
            data-aos-easing="ease-in"
            data-aos-duration="400"
          >
            يسعدنا دائمًا تواصلكم معنا
          </h2>
        </div>
        <div class="contact-content">
          <div class="form-div">
            <p class="text">اكتب رسالتك وسنعاود الاتصال بك قريباً</p>
            <form class="myform" action="#" method="post">
              <div class="inputs">
                <input type="text" name="name" placeholder="الاسم بالكامل*" />
                <input type="text" name="phone" placeholder="رقم الجوال*" />
                <select class="myselect" name="city_id">
                  <option disabled selected value="">المدينة*</option>
                </select>
                <input type="text" name="email" placeholder="البريد الإلكتروني*" />
                <textarea placeholder="نص الرسالة*" name="message" id=""></textarea>
              </div>
              <div class="submit-holder">
                <button>إرسال</button>
              </div>
            </form>
          </div>
          <div class="social-div">
            <h3 class="head">معلومات التواصل</h3>
            <div class="social-items">
              <div class="item">
                <div class="d-flex text-icon">
                  <i class="fa-regular fa-mobile icon"></i>
                  <span class="text"> الجوال</span>
                </div>
                <a href="#" class="item-val phone-val"> {{ setting('phone', '+966500000000') }} </a>
              </div>
              <div class="item">
                <div class="d-flex text-icon">
                  <i class="fa-brands fa-whatsapp icon"></i>
                  <span class="text"> واتس اب</span>
                </div>
                <a href="#" class="item-val phone-val"> {{ setting('whatsapp', '+966500000000') }} </a>
              </div>
              <div class="item">
                <div class="d-flex text-icon">
                  <i class="fa-regular fa-envelope icon"></i>
                  <span class="text"> البريد الإلكتروني</span>
                </div>
                <a href="#" class="item-val"> {{ setting('email', 'info@example.com') }} </a>
              </div>
            </div>
            <div class="social-icons">
              <a href="{{ setting('instagram', '#') }}">
                <i class="fa-brands fa-instagram icon"></i>
              </a>
              <a href="{{ setting('twitter', '#') }}">
                <i class="fa-brands fa-x-twitter icon"></i>
              </a>
              <a href="{{ setting('youtube', '#') }}">
                <i class="fa-brands fa-youtube icon"></i>
              </a>
              <a href="{{ setting('snapchat', '#') }}">
                <i class="fa-brands fa-snapchat icon"></i>
              </a>
              <a href="{{ setting('facebook', '#') }}">
                <i class="fa-brands fa-facebook-f icon"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>
