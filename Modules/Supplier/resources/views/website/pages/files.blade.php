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
                    @php $files = auth('supplier')->user()->files()->with('media')->latest()->paginate(20); @endphp
                    @forelse($files as $idx => $file)
                    <tr class="table-record">
                      <td> {{ $files->firstItem() + $idx }} </td>
                      <td> {{ $file->media->file_name ?? '-' }} </td>
                      <td> {{ optional($file->created_at)->format('H:i - d/m/Y') }} </td>
                      <td class="table-btn">
                        @if($file->media)
                        <a href="{{ $file->media->getUrl() }}" target="_blank">
                          <i class="las la-eye"></i>
                        </a>
                        @endif
                      </td>
                      <td class="table-btn">
                        @if($file->media)
                        <a href="{{ $file->media->getUrl() }}" download>
                          <i class="las la-cloud-download-alt"></i>
                        </a>
                        @endif
                      </td>
                      <td class="table-btn"></td>
                    </tr>
                    @empty
                    <tr class="table-record">
                      <td colspan="6" style="text-align:center;"> لا توجد ملفات متاحة حالياً </td>
                    </tr>
                    @endforelse
                  </tbody>
                </table>
                @if($files->hasPages())
                <ul class="db-pagenation">
                  @foreach($files->links()->elements[0] ?? [] as $page => $url)
                    <li>
                      <a href="{{ $url }}" class="{{ $files->currentPage() === $page ? 'active' : '' }}"> {{ $page }} </a>
                    </li>
                  @endforeach
                </ul>
                @endif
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
