@extends('admin.layouts.admin')
@section('title', 'Manajemen Rumah Sakit')
@section('content')
<div class="container">
    <h2>Manajemen Rumah Sakit</h2>
    <button class="btn btn-primary mb-3" onclick="openCreateModal()">Tambah Rumah Sakit</button>
    <div class="table-responsive">
        <table class="table table-bordered w-100" id="hospital-table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Telepon</th>
                    <th>Email</th>
                    <th>Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

@include('admin.hospital.modal')

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        if ($('#hospital-table').length === 0) {
            console.error('Table not found! Periksa apakah ID #hospital-table ada di HTML.');
            return;
        }

        let table = $('#hospital-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('admin.hospital.index') }}",
                type: "GET"
            },
            columns: [
                { data: 'name', name: 'name' },
                { data: 'address', name: 'address' },
                { data: 'phone', name: 'phone' },
                { data: 'email', name: 'email' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ],
            scrollX: true
        });

        // Handle Submit Create & Edit
        $('#saveBtn').click(function(e) {
            e.preventDefault();
            let id = $('#hospital_id').val();
            let url = id ? `/hospital/${id}` : '/hospital';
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
        window.openEditModal = function(hospital) {
            $('#modal .modal-title').text('Edit Rumah Sakit');
            $('#hospital_id').val(hospital.id);
            $('#name').val(hospital.name);
            $('#address').val(hospital.address);
            $('#phone').val(hospital.phone);
            $('#email').val(hospital.email);
            $('#modal').modal('show');
        };

        // Handle Delete
        $('#confirmDelete').click(function() {
            let id = $('#delete_id').val();
            $.ajax({
                url: `/hospital/${id}`,
                type: 'POST', // Laravel butuh POST + _method=DELETE
                data: { _token: "{{ csrf_token() }}", _method: "DELETE" },
                success: function(response) {
                    $('#deleteModal').modal('hide');
                    table.ajax.reload();
                    alert(response.message);
                },
                error: function(xhr) {
                    console.error(xhr.responseText);
                    alert('Gagal menghapus rumah sakit.');
                }
            });
        });
    });

    function openCreateModal() {
        $('#modal .modal-title').text('Tambah Rumah Sakit');
        $('#modalForm')[0].reset();
        $('#hospital_id').val('');
        $('#modal').modal('show');
    }

    function openEditModal(hospital) {
        $('#modal .modal-title').text('Edit Rumah Sakit');
        $('#hospital_id').val(hospital.id);
        $('#nama').val(hospital.nama);
        $('#modal').modal('show');
    }

    function openDeleteModal(id) {
        $('#delete_id').val(id);
        $('#deleteModal').modal('show');
    }
</script>
@endpush