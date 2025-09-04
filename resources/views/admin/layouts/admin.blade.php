@extends('layouts.app')

@push('styles')
<style>
  body {
      overflow: hidden; /* Hilangkan overflow horizontal */
  }
  .content {
      height: calc(100vh - 56px); /* Sesuaikan dengan tinggi navbar */
      overflow-y: auto; /* Biar cuma content yang bisa di-scroll */
  }
  #sidebar {
      width: 256px;
  }
  .border-left-primary {
  border-left: 0.25rem solid #4e73df !important;
  }
  .border-left-success {
      border-left: 0.25rem solid #1cc88a !important;
  }
  .border-left-info {
      border-left: 0.25rem solid #36b9cc !important;
  }
  /* Sidebar di mobile jadi fixed dan bisa disembunyikan */
  @media (max-width: 991.98px) {
      #sidebar {
          position: fixed;
          top: 89px;
          left: -264px;
          height: 100vh;
          transition: left 0.3s ease-in-out;
          z-index: 1000;
      }

      #sidebar.show {
          left: 0;
      }

      .navbar {
          position: fixed;
          top: 0;
          height: 89px;
          width: 100%;
          z-index: 1050;
      }
      .content {
          padding-top: 89px !important;
          width: 100%;
      }
  }
</style>
@endpush

@section('body')
    @include('components.navbar')
    <div class="d-flex">
        @include('components.sidebar')
        <div class="content flex-grow-1 p-4 isi-content" style="background-color: #FAFAFA;">
            @yield('content')
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('.toggler-btn').on('click', function () {
            $('#sidebar').toggleClass('show');
        });
    });
</script>
@endpush