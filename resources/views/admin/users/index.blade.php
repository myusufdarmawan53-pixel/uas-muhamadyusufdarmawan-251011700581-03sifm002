@extends('admin.template')

@section('title', 'Halaman Kelola User')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Halaman Kelola User</h5>
            <div class="d-flex gap-2">
                <button class="btn btn-primary" id="btnAdd">
                    + Tambah User
                </button>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered w-100" id="tb_users">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Role</th>
                        <th style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah & Edit User -->
<div class="modal fade" id="modalUser" tabindex="-1" aria-labelledby="modalUserTitle" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formUser">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="modalUserTitle">Tambah User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="user_id" name="id">

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" required placeholder="Masukkan nama user">
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" required placeholder="contoh: user@gmail.com">
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Password <span class="text-danger" id="passwordRequired">*</span></label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Minimal 6 karakter">
                        <small class="text-muted" id="passwordHelp" style="display: none;">Kosongkan jika tidak ingin mengubah password.</small>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label fw-semibold">No Telepon</label>
                        <input type="text" class="form-control" id="phone" name="phone" placeholder="Contoh: 08123456789">
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label fw-semibold">Alamat</label>
                        <textarea class="form-control" id="address" name="address" rows="2" placeholder="Masukkan alamat user"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label fw-semibold">Role</label>
                        <select class="form-select" id="role" name="role">
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btnSaveUser">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        const table = $('#tb_users').DataTable({
            ajax: {
                url: "{{ route('list-users') }}",
                dataSrc: 'data',
                method: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + API_TOKEN,
                    'Accept': 'application/json'
                },
                error: function(xhr, error, thrown) {
                    toastr.error('Gagal memuat data user.');
                }
            },
            columns: [
                {
                    data: null,
                    render: function(data, type, row, meta) {
                        return meta.row + 1;
                    }
                },
                { data: 'name' },
                { data: 'email' },
                {
                    data: 'phone',
                    defaultContent: '-'
                },
                {
                    data: 'address',
                    defaultContent: '-'
                },
                {
                    data: 'role',
                    render: function(data) {
                        if (data === 'admin') {
                            return '<span class="badge bg-primary">Admin</span>';
                        }
                        return '<span class="badge bg-secondary">User</span>';
                    }
                },
                {
                    data: null,
                    render: function(data, type, row) {
                        return `
                            <button class="btn btn-sm btn-warning btn-edit me-1" data-id="${row.id}">Edit</button>
                            <button class="btn btn-sm btn-danger btn-delete" data-id="${row.id}">Hapus</button>
                        `;
                    }
                }
            ],
            initComplete: function(settings, json) {
                if (json && json.message) {
                    toastr.success(json.message);
                }
            }
        });

        // 1. Tampilkan modal Tambah User
        $('#btnAdd').on('click', function() {
            $('#formUser')[0].reset();
            $('#user_id').val('');
            $('#modalUserTitle').text('Tambah User');
            $('#password').prop('required', true);
            $('#passwordRequired').show();
            $('#passwordHelp').hide();
            $('#modalUser').modal('show');
        });

        // 2. Tampilkan modal Edit User
        $(document).on('click', '.btn-edit', function() {
            const id = $(this).data('id');
            $('#formUser')[0].reset();
            $('#user_id').val(id);
            $('#modalUserTitle').text('Edit User');
            $('#password').prop('required', false);
            $('#passwordRequired').hide();
            $('#passwordHelp').show();

            $.ajax({
                url: "{{ url('/api/users') }}/" + id,
                type: "GET",
                headers: {
                    'Authorization': 'Bearer ' + API_TOKEN,
                    'Accept': 'application/json'
                },
                success: function(res) {
                    if (res && res.data) {
                        $('#name').val(res.data.name);
                        $('#email').val(res.data.email);
                        $('#phone').val(res.data.phone || '');
                        $('#address').val(res.data.address || '');
                        $('#role').val(res.data.role || 'user');
                        $('#modalUser').modal('show');
                    }
                },
                error: function(xhr) {
                    toastr.error('Gagal mengambil detail user.');
                }
            });
        });

        // 3. Simpan data (Tambah / Edit)
        $('#formUser').on('submit', function(e) {
            e.preventDefault();
            const id = $('#user_id').val();
            const isEdit = id ? true : false;
            const url = isEdit ? "{{ url('/api/users') }}/" + id : "{{ url('/api/users') }}";
            const method = isEdit ? "PUT" : "POST";

            const payload = {
                name: $('#name').val(),
                email: $('#email').val(),
                phone: $('#phone').val(),
                address: $('#address').val(),
                role: $('#role').val()
            };

            const password = $('#password').val();
            if (password) {
                payload.password = password;
            }

            $.ajax({
                url: url,
                type: method,
                headers: {
                    'Authorization': 'Bearer ' + API_TOKEN,
                    'Accept': 'application/json'
                },
                data: payload,
                success: function(res) {
                    toastr.success(res.message || (isEdit ? 'User berhasil diperbarui.' : 'User berhasil dibuat.'));
                    $('#modalUser').modal('hide');
                    table.ajax.reload();
                },
                error: function(xhr) {
                    let msg = 'Terjadi kesalahan saat menyimpan data user.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        const errors = xhr.responseJSON.errors;
                        const firstKey = Object.keys(errors)[0];
                        if (firstKey && errors[firstKey]) {
                            msg = Array.isArray(errors[firstKey]) ? errors[firstKey][0] : errors[firstKey];
                        }
                    }
                    toastr.error(msg);
                }
            });
        });

        // 4. Hapus User
        $(document).on('click', '.btn-delete', function() {
            const id = $(this).data('id');
            if (confirm('Apakah Anda yakin ingin menghapus user ini?')) {
                $.ajax({
                    url: "{{ url('/api/users') }}/" + id,
                    type: "DELETE",
                    headers: {
                        'Authorization': 'Bearer ' + API_TOKEN,
                        'Accept': 'application/json'
                    },
                    success: function(res) {
                        toastr.success(res.message || 'User berhasil dihapus.');
                        table.ajax.reload();
                    },
                    error: function(xhr) {
                        toastr.error('Gagal menghapus user.');
                    }
                });
            }
        });
    });
</script>
@endpush
