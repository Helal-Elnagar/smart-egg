
<!DOCTYPE html>
<html lang="ar" dir="rtl">
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>البيضة الذكية / طلباتي </title>
    <link rel="icon" href="images/fav.png" type="image/png" />
    <link rel="stylesheet" href="css/line-awesome.min.css" />
    <link rel="stylesheet" href="css/bootstrap.css" />
    <link rel="stylesheet" href="css/bootstrap-rtl.min.css" />
    <link rel="stylesheet" href="css/fonts.css" />
    <link rel="stylesheet" href="css/style.css" />
  </head>
  <body>
    <!-- preloader -->
    <div class="preloader">
      <div class="progress">
        <div class="progress-bar"></div>
      </div>
    </div>
    <!-- preloader -->
    <!-- header section -->
    <header>
      <div class="top-header">
        <div class="container">
          <div class="nav-header">
            <div class="img-logo">
              <a href="#">
                <img src="images/fav.png" class="img-responsive" />
              </a>
            </div>
            <div class="header-icons-and-language">
              <ul class="top-header-list">
                <li>
                  <a href="notifications.html">
                    <div class="notification-icon">
                      <i class="las la-bell top-header-list-icon"></i>
                      <span class="notification-no"></span>
                    </div>
                  </a>
                </li>
                <li>
                  <div class="dropdown dropdown-div">
                    <button class="dropbtn">
                      <i class="las la-user top-header-list-icon"></i>
                    </button>
                    <div class="dropdown-content">
                      <a href="#">تسجيل خروج </a>
                      <a href="#"> حذف الحساب </a>
                    </div>
                  </div>
                </li>
                <li class="hidden-lg hidden-md">
                  <i class="las la-bars top-header-list-icon menu-id"></i>
                </li>
              </ul>
              <a href="waiting-proposals-en.html" class="language-anchor hidden-xs hidden-sm">English</a>
            </div>
          </div>
        </div>
      </div>
      <!-- end top header-->
      </div>
    </header>
    <!-- header section     -->
    <!--  dashboard -->
    <div class="container">
      <div class="dashboard-section">
        <div class="navgition">
          <i class="las la-times menu-id bars-icon hidden-lg hidden-md"></i>
          <ul class="my-account-list big-menu list-unstyled">
            <li>
              <i class="las la-chart-pie nav-icon"></i>
              <a href="statistics.html"> الإحصائيات </a>
            </li>
            <li class="active">
              <i class="las la-clipboard-list nav-icon"></i>
              <a href="orders.html"> طلباتي </a>
            </li>
            <li>
              <i class="las la-file nav-icon"></i>
              <a href="files.html"> ملفاتي </a>
            </li>
            <li>
              <i class="las la-bell nav-icon"></i>
              <a href="notifications.html"> الإشعارات </a>
            </li>
            <li>
              <i class="las la-wallet nav-icon"></i>
              <a href="wallet.html"> المحفظة الإلكترونية </a>
            </li>
          </ul>
          <a href="waiting-proposals-en.html" class="language-anchor hidden-lg hidden-md">English</a>
        </div>
        <div class="dashboard-content">
          <div class="dashboard-title-bar">
            <h2 class="dashboard-title">
              <i class="las la-arrow-right dashboard-title-icon"></i> تفاصيل الطلب #123
            </h2>
            <!-- send-proposal modal -->
            <button type="button" class="send-proposal-btn" data-toggle="modal" data-target="#sendProposalModal"> إرسال عرض سعر </button>
            <!-- Modal -->
            <div class="modal fade" id="sendProposalModal" tabindex="-1" aria-labelledby="sendProposalModalLabel" aria-hidden="true">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="sendProposalModalLabel">إرسال عرض سعر </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                    </button>
                  </div>
                  <div class="modal-body">
                    <div class="proposal-block">
                      <div class="product-details">
                        <div class="product-img">
                          <img class="img-responsive" src="images/01.png" alt="product image">
                        </div>
                        <div class="product-text">
                          <h3 class="product-title"> كرتون بيض وسط ابيض - طبق 30 بيضة </h3>
                          <ul class="product-details-list">
                            <li>
                              <i class="las la-border-all product-details-list-icon"></i> بيض الدواجن
                            </li>
                            <li>
                              <i class="las la-weight-hanging product-details-list-icon"></i> وسط
                            </li>
                          </ul>
                          <ul class="product-details-list">
                            <li class="product-details-list-label"> الكمية المطلوبة </li>
                            <li> 150 </li>
                          </ul>
                        </div>
                      </div>
                      <div class="proposal-inputs">
                        <div class="form-block">
                          <label class="form-label"> خيارات التغليف </label>
                          <div class="form-input-div">
                            <i class="las la-angle-down arrow-icon"></i>
                            <select class="form-input-1">
                              <option>كرتون</option>
                              <option>كرتون</option>
                              <option>كرتون</option>
                              <option>كرتون</option>
                            </select>
                          </div>
                        </div>
                        <div class="form-block">
                          <label class="form-label"> السعر </label>
                          <div class="form-input-div">
                            <span class="arrow-icon"> ر.س </span>
                            <input type="text" class="form-input-1" placeholder="">
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="proposal-block">
                      <div class="product-details">
                        <div class="product-img">
                          <img class="img-responsive" src="images/02.png" alt="product image">
                        </div>
                        <div class="product-text">
                          <h3 class="product-title"> دجاج مجمد 1100 جرام </h3>
                          <ul class="product-details-list">
                            <li>
                              <i class="las la-border-all product-details-list-icon"></i> بيض الدواجن
                            </li>
                            <li>
                              <i class="las la-weight-hanging product-details-list-icon"></i> 1100 جرام
                            </li>
                          </ul>
                          <ul class="product-details-list">
                            <li class="product-details-list-label"> الكمية المطلوبة </li>
                            <li> 150 </li>
                          </ul>
                        </div>
                      </div>
                      <div class="proposal-inputs">
                        <div class="form-block">
                          <label class="form-label"> خيارات التغليف </label>
                          <div class="form-input-div">
                            <i class="las la-angle-down arrow-icon"></i>
                            <select class="form-input-1">
                              <option>كرتون</option>
                              <option>كرتون</option>
                              <option>كرتون</option>
                              <option>كرتون</option>
                            </select>
                          </div>
                        </div>
                        <div class="form-block">
                          <label class="form-label"> السعر </label>
                          <div class="form-input-div">
                            <span class="arrow-icon"> ر.س </span>
                            <input type="text" class="form-input-1" placeholder="">
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="submit-btn-div">
                    <button type="submit" class="submit-btn"> إرسال </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <ul class="order-list order-list-block">
            <li>
              <label class="order-label">
                <i class="las la-hashtag order-list-icon"></i> رقم الجولة </label> #123
            </li>
            <li>
              <label class="order-label">
                <i class="las la-calendar order-list-icon"></i> تاريخ ووقت إنشاء الجولة </label> 2023/03/01
            </li>
            <li>
              <label class="order-label">
                <i class="las la-credit-card order-list-icon"></i> طريقة الدفع </label> كاش
            </li>
          </ul>
          <div class="order-status-block">
            <label class="order-label">
              <i class="las la-tag order-list-icon"></i> حالة الطلب </label>
            <ul class="linked-list">
              <li class="active">
                <i class="las la-check linked-list-icon"></i> في انتظار عروض الأسعار <span class="price-note"> باقي 00:45 على انتهاء الجولة </span>
              </li>
              <li>
                <i class="las la-check linked-list-icon"></i> تم إرسال عرض سعر
              </li>
              <li>
                <i class="las la-check linked-list-icon"></i> في انتظار قبول عرض السعر
              </li>
              <li>
                <i class="las la-check linked-list-icon"></i> في انتظار التأكيد والدفع
              </li>
              <li>
                <i class="las la-check linked-list-icon"></i> تم الدفع وجاري التحويل
              </li>
              <li>
                <i class="las la-check linked-list-icon"></i> جاري التجهيز
              </li>
              <li>
                <i class="las la-check linked-list-icon"></i> تم التجهيز
              </li>
              <li>
                <i class="las la-check linked-list-icon"></i> جاري الشحن
              </li>
              <li>
                <i class="las la-check linked-list-icon"></i> تم الشحن
              </li>
            </ul>
          </div>
          <div class="order-status-block">
            <label class="order-label">
              <i class="las la-truck order-list-icon"></i> عنوان استلام الطلبية </label>
            <p class="order-text"> عبدالله صالح </p>
            <p class="order-text"> 43 شارع صلاح الدين الأيوبي - الملز - خلف البنك الأهلي </p>
            <p class="order-text"> 0540000000 </p>
          </div>
          <div class="order-status-block">
            <label class="order-label">
              <i class="las la-comment order-list-icon"></i> الملاحظات والشروط </label>
            <p class="order-text"> هنالك العديد من الأنواع المتوفرة لنصوص لوريم إيبسوم، ولكن الغالبية تم تعديلها بشكل ما عبر إدخال بعض النوادر أو الكلمات العشوائية إلى النص. هنالك العديد من الأنواع المتوفرة لنصوص لوريم إيبسوم، ولكن الغالبية تم تعديلها بشكل ما عبر إدخال بعض النوادر أو الكلمات العشوائية إلى النص. </p>
          </div>
          <div class="order-status-block">
            <label class="order-label">
              <i class="las la-file order-list-icon"></i> المرفقات </label>
            <div class="attachment-bar">
              <div class="attachment-details">
                <span class="order-text"> filename.pdf </span>
                <span class="attachment-name"> العميل: عبدالله صالح </span>
              </div>
              <button class="download-link"> تحميل </button>
            </div>
            <div class="attachment-bar">
              <div class="attachment-details">
                <span class="order-text"> filename.pdf </span>
                <span class="attachment-name"> العميل: عبدالله صالح </span>
              </div>
              <button class="download-link"> تحميل </button>
            </div>
          </div>
          <div class="order-status-block">
            <label class="order-label">
              <i class="las la-boxes order-list-icon"></i> المنتجات </label>
            <div class="proposal-block">
              <div class="product-details">
                <div class="product-img">
                  <img class="img-responsive" src="images/01.png" alt="product image">
                </div>
                <div class="product-text">
                  <h3 class="product-title"> كرتون بيض وسط ابيض - طبق 30 بيضة </h3>
                  <ul class="product-details-list">
                    <li>
                      <i class="las la-border-all product-details-list-icon"></i> بيض الدواجن
                    </li>
                    <li>
                      <i class="las la-weight-hanging product-details-list-icon"></i> وسط
                    </li>
                  </ul>
                  <ul class="product-details-list">
                    <li class="product-details-list-label"> الكمية المطلوبة </li>
                    <li> 150 </li>
                  </ul>
                </div>
              </div>
            </div>
            <div class="proposal-block">
              <div class="product-details">
                <div class="product-img">
                  <img class="img-responsive" src="images/02.png" alt="product image">
                </div>
                <div class="product-text">
                  <h3 class="product-title"> دجاج مجمد 1100 جرام </h3>
                  <ul class="product-details-list">
                    <li>
                      <i class="las la-border-all product-details-list-icon"></i> بيض الدواجن
                    </li>
                    <li>
                      <i class="las la-weight-hanging product-details-list-icon"></i> 1100 جرام
                    </li>
                  </ul>
                  <ul class="product-details-list">
                    <li class="product-details-list-label"> الكمية المطلوبة </li>
                    <li> 150 </li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- dashboard -->
    <!-- footer section -->
    <footer class="footer-div">
      <div class="container">
        <div class="footer-content">
          <span class="copy-right"> © مؤسسة البيضة الذكية 2023 - جميع الحقوق محفوظة </span>
          <div class="social-section">
            <ul class="social-list">
              <li>
                <a href="#" class="social-icon">
                  <i class="lab la-telegram"></i>
                </a>
              </li>
              <li>
                <a href="#" class="social-icon">
                  <i class="lab la-youtube"></i>
                </a>
              </li>
              <li>
                <a href="#" class="social-icon">
                  <i class="lab la-instagram"></i>
                </a>
              </li>
              <li>
                <a href="#" class="social-icon">
                  <i class="lab la-twitter"></i>
                </a>
              </li>
              <li>
                <a href="#" class="social-icon">
                  <i class="lab la-facebook-f"></i>
                </a>
              </li>
            </ul>
            <a href="contact.html" class="contact-link"> تواصل معنا </a>
          </div>
        </div>
      </div>
    </footer>
    <!-- footer section -->
    <!-- arrow to top -->
    <a class="arrow-top">
      <i class="las la-arrow-up"></i>
    </a>
    <!-- arrow to top -->
    <script src="js/jquery-2.1.1.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/script.js"></script>
  </body>
</html>