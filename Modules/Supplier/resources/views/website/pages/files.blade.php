@extends('supplier::website.partials.master')
@section('title','البيضة الذكية / ملفاتي')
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
            <h2 class="dashboard-title"> ملفاتي </h2>
          </div>
          <!-- files Nav tabs -->
          <ul class="nav nav-tabs files-tabs" role="tablist">
            <li class="nav-item file-nav-item active">
              <a class="nav-link file-nav-link " data-toggle="tab" href="#user" role="tab">ملفات المستخدم </a>
            </li>
            <li class="nav-item file-nav-item">
              <a class="nav-link file-nav-link " data-toggle="tab" href="#adminstration" role="tab">ملفات مرسلة من الإدارة </a>
            </li>
          </ul>
          <!-- Tab panes -->
          <div class="tab-content">
            <div class="tab-pane active" id="user" role="tabpanel">
              <div class="dashboard-table-div ">
                <table class="dashboard-table">
                  <tbody>
                    <tr class="table-head">
                      <th> # </th>
                      <th> اسم الملف </th>
                      <th> تاريخ الإضافة </th>
                      <th></th>
                      <th></th>
                      <th></th>
                    </tr>
                    <tr class="table-record">
                      <td> 1 </td>
                      <td> filename.pdf </td>
                      <td> 10:32 - 15/02/2023 </td>
                      <td class="table-btn">
                        <button>
                          <i class="las la-eye"></i>
                        </button>
                      </td>
                      <td class="table-btn">
                        <button>
                          <i class="las la-cloud-download-alt"></i>
                        </button>
                      </td>
                      <td class="table-btn">
                        <button class="delete-product">
                          <i class="las la-trash"></i>
                        </button>
                      </td>
                    </tr>
                    <tr class="table-record">
                      <td> 1 </td>
                      <td> filename.pdf </td>
                      <td> 10:32 - 15/02/2023 </td>
                      <td class="table-btn">
                        <button>
                          <i class="las la-eye"></i>
                        </button>
                      </td>
                      <td class="table-btn">
                        <button>
                          <i class="las la-cloud-download-alt"></i>
                        </button>
                      </td>
                      <td class="table-btn">
                        <button class="delete-product">
                          <i class="las la-trash"></i>
                        </button>
                      </td>
                    </tr>
                    <tr class="table-record">
                      <td> 1 </td>
                      <td> filename.pdf </td>
                      <td> 10:32 - 15/02/2023 </td>
                      <td class="table-btn">
                        <button>
                          <i class="las la-eye"></i>
                        </button>
                      </td>
                      <td class="table-btn">
                        <button>
                          <i class="las la-cloud-download-alt"></i>
                        </button>
                      </td>
                      <td class="table-btn">
                        <button class="delete-product">
                          <i class="las la-trash"></i>
                        </button>
                      </td>
                    </tr>
                    <tr class="table-record">
                      <td> 1 </td>
                      <td> filename.pdf </td>
                      <td> 10:32 - 15/02/2023 </td>
                      <td class="table-btn">
                        <button>
                          <i class="las la-eye"></i>
                        </button>
                      </td>
                      <td class="table-btn">
                        <button>
                          <i class="las la-cloud-download-alt"></i>
                        </button>
                      </td>
                      <td class="table-btn">
                        <button class="delete-product">
                          <i class="las la-trash"></i>
                        </button>
                      </td>
                    </tr>
                    <tr class="table-record">
                      <td> 1 </td>
                      <td> filename.pdf </td>
                      <td> 10:32 - 15/02/2023 </td>
                      <td class="table-btn">
                        <button>
                          <i class="las la-eye"></i>
                        </button>
                      </td>
                      <td class="table-btn">
                        <button>
                          <i class="las la-cloud-download-alt"></i>
                        </button>
                      </td>
                      <td class="table-btn">
                        <button class="delete-product">
                          <i class="las la-trash"></i>
                        </button>
                      </td>
                    </tr>
                    <tr class="table-record">
                      <td> 1 </td>
                      <td> filename.pdf </td>
                      <td> 10:32 - 15/02/2023 </td>
                      <td class="table-btn">
                        <button>
                          <i class="las la-eye"></i>
                        </button>
                      </td>
                      <td class="table-btn">
                        <button>
                          <i class="las la-cloud-download-alt"></i>
                        </button>
                      </td>
                      <td class="table-btn">
                        <button class="delete-product">
                          <i class="las la-trash"></i>
                        </button>
                      </td>
                    </tr>
                  </tbody>
                </table>
                <ul class="db-pagenation">
                  <li>
                    <a href="#"> 1 </a>
                  </li>
                  <li>
                    <a href="#" class="active"> 2 </a>
                  </li>
                  <li>
                    <a href="#"> 3 </a>
                  </li>
                  <li>
                    <a href="#"> 4 </a>
                  </li>
                  <li>
                    <a href="#"> 5 </a>
                  </li>
                </ul>
              </div>
            </div>
            <div class="tab-pane" id="adminstration" role="tabpanel">
              <div class="dashboard-table-div ">
                <table class="dashboard-table">
                  <tbody>
                    <tr class="table-head">
                      <th> # </th>
                      <th> اسم الملف </th>
                      <th> تاريخ الإضافة </th>
                      <th></th>
                      <th></th>
                      <th></th>
                    </tr>
                    <tr class="table-record">
                      <td> 1 </td>
                      <td> filename.pdf </td>
                      <td> 10:32 - 15/02/2023 </td>
                      <td class="table-btn">
                        <button>
                          <i class="las la-eye"></i>
                        </button>
                      </td>
                      <td class="table-btn">
                        <button>
                          <i class="las la-cloud-download-alt"></i>
                        </button>
                      </td>
                      <td class="table-btn">
                        <button class="delete-product">
                          <i class="las la-trash"></i>
                        </button>
                      </td>
                    </tr>
                    <tr class="table-record">
                      <td> 1 </td>
                      <td> filename.pdf </td>
                      <td> 10:32 - 15/02/2023 </td>
                      <td class="table-btn">
                        <button>
                          <i class="las la-eye"></i>
                        </button>
                      </td>
                      <td class="table-btn">
                        <button>
                          <i class="las la-cloud-download-alt"></i>
                        </button>
                      </td>
                      <td class="table-btn">
                        <button class="delete-product">
                          <i class="las la-trash"></i>
                        </button>
                      </td>
                    </tr>
                    <tr class="table-record">
                      <td> 1 </td>
                      <td> filename.pdf </td>
                      <td> 10:32 - 15/02/2023 </td>
                      <td class="table-btn">
                        <button>
                          <i class="las la-eye"></i>
                        </button>
                      </td>
                      <td class="table-btn">
                        <button>
                          <i class="las la-cloud-download-alt"></i>
                        </button>
                      </td>
                      <td class="table-btn">
                        <button class="delete-product">
                          <i class="las la-trash"></i>
                        </button>
                      </td>
                    </tr>
                    <tr class="table-record">
                      <td> 1 </td>
                      <td> filename.pdf </td>
                      <td> 10:32 - 15/02/2023 </td>
                      <td class="table-btn">
                        <button>
                          <i class="las la-eye"></i>
                        </button>
                      </td>
                      <td class="table-btn">
                        <button>
                          <i class="las la-cloud-download-alt"></i>
                        </button>
                      </td>
                      <td class="table-btn">
                        <button class="delete-product">
                          <i class="las la-trash"></i>
                        </button>
                      </td>
                    </tr>
                    <tr class="table-record">
                      <td> 1 </td>
                      <td> filename.pdf </td>
                      <td> 10:32 - 15/02/2023 </td>
                      <td class="table-btn">
                        <button>
                          <i class="las la-eye"></i>
                        </button>
                      </td>
                      <td class="table-btn">
                        <button>
                          <i class="las la-cloud-download-alt"></i>
                        </button>
                      </td>
                      <td class="table-btn">
                        <button class="delete-product">
                          <i class="las la-trash"></i>
                        </button>
                      </td>
                    </tr>
                    <tr class="table-record">
                      <td> 1 </td>
                      <td> filename.pdf </td>
                      <td> 10:32 - 15/02/2023 </td>
                      <td class="table-btn">
                        <button>
                          <i class="las la-eye"></i>
                        </button>
                      </td>
                      <td class="table-btn">
                        <button>
                          <i class="las la-cloud-download-alt"></i>
                        </button>
                      </td>
                      <td class="table-btn">
                        <button class="delete-product">
                          <i class="las la-trash"></i>
                        </button>
                      </td>
                    </tr>
                  </tbody>
                </table>
                <ul class="db-pagenation">
                  <li>
                    <a href="#"> 1 </a>
                  </li>
                  <li>
                    <a href="#" class="active"> 2 </a>
                  </li>
                  <li>
                    <a href="#"> 3 </a>
                  </li>
                  <li>
                    <a href="#"> 4 </a>
                  </li>
                  <li>
                    <a href="#"> 5 </a>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- dashboard -->
  @include('supplier::website.partials.footer')
@endsection
