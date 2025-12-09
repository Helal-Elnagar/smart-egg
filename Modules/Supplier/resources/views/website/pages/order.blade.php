@extends('supplier::website.partials.master')
@section('title','البيضة الذكية / تفاصيل الطلب')
@section('header')
  @include('supplier::website.partials.top-header')
@endsection
@section('content')
    <!--  dashboard -->
    <div class="container">
      <div class="dashboard-section">
        @include('supplier::website.partials.sidebar')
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
                          <img class="img-responsive" src="{{ asset('supplier/images/01.png') }}" alt="product image">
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
                          <img class="img-responsive" src="{{ asset('supplier/images/02.png') }}" alt="product image">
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
                  <img class="img-responsive" src="{{ asset('supplier/images/01.png') }}" alt="product image">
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
                  <img class="img-responsive" src="{{ asset('supplier/images/02.png') }}" alt="product image">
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
  @include('supplier::website.partials.footer')
@endsection
