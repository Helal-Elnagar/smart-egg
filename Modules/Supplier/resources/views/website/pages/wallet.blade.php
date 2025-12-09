@extends('supplier::website.partials.master')
@section('title','البيضة الذكية / المحفظة الإلكترونية')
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
               <h2 class="dashboard-title"> المحفظة الإلكترونية </h2>
            </div>
            <div class="wallet-info-bar">
               <div class="wallet-info-text">
                  إجمالي رصيد محفظتك
                  <span class="wallet-info-answer">
                  3285 SAR
                  </span>
               </div>
               <a href="#" class="charge-link">
               طلب سحب رصيد
               </a>
            </div>
            <label class="order-label wallet-label">
            تاريخ العمليات على المحفظة
            </label>
            <!-- files Nav tabs -->
            <ul class="nav nav-tabs files-tabs" role="tablist">
               <li class="nav-item file-nav-item active">
                  <a class="nav-link file-nav-link " data-toggle="tab" href="#using" role="tab"> الإستخدام </a>
               </li>
               <li class="nav-item file-nav-item">
                  <a class="nav-link file-nav-link " data-toggle="tab" href="#add" role="tab">  الإضافة  </a>
               </li>
               <li class="nav-item file-nav-item">
                  <a class="nav-link file-nav-link " data-toggle="tab" href="#dual" role="tab">  السحب  </a>
               </li>
            </ul>
            <!-- Tab panes -->
            <div class="tab-content">
               <div class="tab-pane active" id="using" role="tabpanel">
                  <div class="wallet-block">
                     <div class="wallet-details-2">
                        <span class="not-date"> 2023-03-02 - 09:45 </span>
                        <div class="wallet-info-2">
                           <div class="wallet-info">
                              عملية رقم 123
                              <span class="wallet-note">
                              استراد عميل لقيمة الطلبية
                              </span>
                              </span>
                           </div>
                           <span class="wallet-price">
                           60.95 ر.س
                           </span>
                        </div>
                     </div>
                  </div>
                  <div class="wallet-block">
                     <div class="wallet-details-2">
                        <span class="not-date"> 2023-03-02 - 09:45 </span>
                        <div class="wallet-info-2">
                           <div class="wallet-info">
                              عملية رقم 123
                              <span class="wallet-note">
                              استراد عميل لقيمة الطلبية
                              </span>
                              </span>
                           </div>
                           <span class="wallet-price">
                           60.95 ر.س
                           </span>
                        </div>
                     </div>
                  </div>
                  <div class="wallet-block">
                     <div class="wallet-details-2">
                        <span class="not-date"> 2023-03-02 - 09:45 </span>
                        <div class="wallet-info-2">
                           <div class="wallet-info">
                              عملية رقم 123
                              <span class="wallet-note">
                              استراد عميل لقيمة الطلبية
                              </span>
                              </span>
                           </div>
                           <span class="wallet-price">
                           60.95 ر.س
                           </span>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="tab-pane" id="add" role="tabpanel">
                  <div class="wallet-block-2">
                     <div class="wallet-details-2">
                        <div class="date-bar">
                           <span class="not-date"> #1254 </span>
                           <span class="not-date"> 2023-03-02 - 09:45 </span>
                        </div>
                        <div class="wallet-info-2">
                           عملية رقم 123
                           <span class="wallet-price">
                           60.95 ر.س
                           </span>
                        </div>
                        <div class="wallet-info-2">
                           <span class="wallet-note-2">
                           قيمة المستحق
                           </span>
                           <span class="wallet-price-2">
                           40.95 ر.س
                           </span>
                        </div>
                     </div>
                     <p class="wallet-p">
                        خلافاَ للإعتقاد السائد فإن لوريم إيبسوم ليس نصاَ عشوائياً، بل إن له جذور في الأدب اللاتيني الكلاسيكي
                     </p>
                  </div>
                  <div class="wallet-block-2">
                     <div class="wallet-details-2">
                        <div class="date-bar">
                           <span class="not-date"> #1254 </span>
                           <span class="not-date"> 2023-03-02 - 09:45 </span>
                        </div>
                        <div class="wallet-info-2">
                           عملية رقم 123
                           <span class="wallet-price">
                           60.95 ر.س
                           </span>
                        </div>
                        <div class="wallet-info-2">
                           <span class="wallet-note-2">
                           قيمة المستحق
                           </span>
                           <span class="wallet-price-2">
                           40.95 ر.س
                           </span>
                        </div>
                     </div>
                     <p class="wallet-p">
                        خلافاَ للإعتقاد السائد فإن لوريم إيبسوم ليس نصاَ عشوائياً، بل إن له جذور في الأدب اللاتيني الكلاسيكي
                     </p>
                  </div>
               </div>
               <div class="tab-pane" id="dual" role="tabpanel">
                  <div class="wallet-block-2">
                     <div class="wallet-details-2">
                        <div class="date-bar">
                           <span class="not-date"> #1254 </span>
                           <span class="not-date"> 2023-03-02 - 09:45 </span>
                        </div>
                        <div class="wallet-info-2">
                           <div class="wallet-info">
                              عملية رقم 123
                              <span class="wallet-status review">
                              جاري المراجعة
                              </span>
                              </span>
                           </div>
                           <span class="wallet-price">
                           60.95 ر.س
                           </span>
                        </div>
                        <p class="wallet-p">
                           خلافاَ للإعتقاد السائد فإن لوريم إيبسوم ليس نصاَ عشوائياً، بل إن له جذور في الأدب اللاتيني الكلاسيكي
                        </p>
                     </div>
                  </div>
                  <div class="wallet-block-2">
                     <div class="wallet-details-2">
                        <div class="date-bar">
                           <span class="not-date"> #1254 </span>
                           <span class="not-date"> 2023-03-02 - 09:45 </span>
                        </div>
                        <div class="wallet-info-2">
                           <div class="wallet-info">
                              عملية رقم 123
                              <span class="wallet-status cancelled">
                              ملغي
                              </span>
                              </span>
                           </div>
                           <span class="wallet-price">
                           60.95 ر.س
                           </span>
                        </div>
                        <p class="wallet-p">
                           خلافاَ للإعتقاد السائد فإن لوريم إيبسوم ليس نصاَ عشوائياً، بل إن له جذور في الأدب اللاتيني الكلاسيكي
                        </p>
                     </div>
                  </div>
                  <div class="wallet-block-2">
                     <div class="wallet-details-2">
                        <div class="date-bar">
                           <span class="not-date"> #1254 </span>
                           <span class="not-date"> 2023-03-02 - 09:45 </span>
                        </div>
                        <div class="wallet-info-2">
                           <div class="wallet-info">
                              عملية رقم 123
                              <span class="wallet-status completed">
                              مكتمل
                              </span>
                              </span>
                           </div>
                           <span class="wallet-price">
                           60.95 ر.س
                           </span>
                        </div>
                        <p class="wallet-p">
                           خلافاَ للإعتقاد السائد فإن لوريم إيبسوم ليس نصاَ عشوائياً، بل إن له جذور في الأدب اللاتيني الكلاسيكي
                        </p>
                        <button class="reciept-btn">
                        <i class="las la-cloud-download-alt download-icon"></i>
                        إيصال التحويل
                        </button>
                     </div>
                  </div>
                  <div class="wallet-block-2">
                     <div class="wallet-details-2">
                        <div class="date-bar">
                           <span class="not-date"> #1254 </span>
                           <span class="not-date"> 2023-03-02 - 09:45 </span>
                        </div>
                        <div class="wallet-info-2">
                           <div class="wallet-info">
                              عملية رقم 123
                              <span class="wallet-status completed">
                              مكتمل
                              </span>
                              </span>
                           </div>
                           <span class="wallet-price">
                           60.95 ر.س
                           </span>
                        </div>
                        <p class="wallet-p">
                           خلافاَ للإعتقاد السائد فإن لوريم إيبسوم ليس نصاَ عشوائياً، بل إن له جذور في الأدب اللاتيني الكلاسيكي
                        </p>
                        <button class="reciept-btn">
                        <i class="las la-cloud-download-alt download-icon"></i>
                        إيصال التحويل
                        </button>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- dashboard -->
  @include('supplier::website.partials.footer')
@endsection
