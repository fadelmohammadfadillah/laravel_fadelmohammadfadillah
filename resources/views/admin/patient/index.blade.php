@extends('admin.layouts.admin')
@section('title', 'Manajemen Pasien')
@section('content')
<div class="container">
    <h2>Manajemen Pasien</h2>
    <div class="d-flex align-items-center mb-3">
        <button class="btn btn-primary me-3" onclick="openCreateModal()">Tambah Pasien</button>

        {{-- Dropdown filter Rumah Sakit --}}
        <select id="filter_hospital" class="form-select w-auto">
            <option value="">-- Semua Rumah Sakit --</option>
            @foreach($hospitals as $hospital) 
            <option value="{{ $hospital->id }}">{{ $hospital->name }}</option>
            @endforeach
        </select>
        <div class="icon"><i class="bi bi-filter"></i></div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered w-100" id="patient-table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Telepon</th>
                    <th>Rumah Sakit</th>
                    <th>Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

@include('admin.patient.modal')

@endsection

@push('scripts')
<script>
  function loadHospitals() {
      $.ajax({
          url: "{{ route('admin.hospital.list') }}", // Route baru untuk ambil rumah sakit
          type: "GET",
          success: function(response) {
              let options = '<option value="">-- Pilih Rumah Sakit --</option>';
              response.forEach(hospital => {
                  options += `<option value="${hospital.id}">${hospital.name}</option>`;
              });
              $('#hospital_id').html(options);
          },
          error: function(xhr) {
              console.error(xhr.responseText);
          }
      });
    }
    $(document).ready(function() {
        if ($('#patient-table').length === 0) {
            console.error('Table not found! Periksa apakah ID #patient-table ada di HTML.');
            return;
        }

        let table = $('#patient-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('admin.patient.index') }}",
                type: "GET",
                data: function(data) {
                    data.hospital_id = $('#filter_hospital').val();
                }
            },
            columns: [
                { data: 'name', name: 'name' },
                { data: 'address', name: 'address' },
                { data: 'phone', name: 'phone' },
                { data: 'hospitals.name', name: 'hospitals.name' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ],
            scrollX: true
        });

        // Event filter
        $('#filter_hospital').change(function() {
            table.ajax.reload();
        });

        // Handle Submit Create & Edit
        $('#saveBtn').click(function(e) {
            e.preventDefault();
            let id = $('#patient_id').val();
            let url = id ? `/patient/${id}` : '/patient';
            let method = id ? 'PUT' : 'POST';

            $.ajax({
                url: url,
                type: "POST", // Laravel butuh POST untuk spoofing method
                data: $('#modalForm').serialize() + '&_method=' + method,
                success: function(response) {
                    $('#modal').modal('hide');
                    table.ajax.reload();
                    alert(response.message);
                },
                error: function(xhr) {
                    console.error(xhr.responseText);
                    alert('Terjadi kesalahan saat menyimpan data!');
                }
            });
        });

        // Handle Edit
        window.openEditModal = function(patient) {
            $('#modal .modal-title').text('Edit Pasien');
            $('#patient_id').val(patient.id);
            $('#name').val(patient.name);
            $('#address').val(patient.address);
            $('#phone').val(patient.phone);
            $('#hospital_id').val(patient.hospital_id);
            $.ajax({
                url: "{{ route('admin.hospital.list') }}",
                type: "GET",
                success: function(response) {
                    let options = '<option value="">-- Pilih Rumah Sakit --</option>';
                    response.forEach(hospital => {
                        options += `<option value="${hospital.id}" ${patient.hospital_id == hospital.id ? 'selected' : ''}>${hospital.name}</option>`;
                    });
                    $('#hospital_id').html(options);
                },
                error: function(xhr) {
                    console.error(xhr.responseText);
                }
            });
            $('#modal').modal('show');
        };

        // Handle Delete
        $('#confirmDelete').click(function() {
            let id = $('#delete_id').val();
            $.ajax({
                url: `/patient/${id}`,
                type: 'POST', // Laravel butuh POST + _method=DELETE
                data: { _token: "{{ csrf_token() }}", _method: "DELETE" },
                success: function(response) {
                    $('#deleteModal').modal('hide');
                    table.ajax.reload();
                    alert(response.message);
                },
                error: function(xhr) {
                    console.error(xhr.responseText);
                    alert('Gagal menghapus pasien.');
                }
            });
        });
    });

    function openCreateModal() {
        $('#modal .modal-title').text('Tambah Pasien');
        $('#modalForm')[0].reset();
        $('#patient_id').val('');
        loadHospitals();
        $('#modal').modal('show');
    }

    function openEditModal(patient) {
        $('#modal .modal-title').text('Edit Pasien');
        $('#patient_id').val(patient.id);
        $('#nama').val(patient.nama);
        $('#modal').modal('show');
    }

    function openDeleteModal(id) {
        $('#delete_id').val(id);
        $('#deleteModal').modal('show');
    }
</script>
@endpush