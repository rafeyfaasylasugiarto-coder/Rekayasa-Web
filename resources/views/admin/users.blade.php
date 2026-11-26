@extends('admin.template')

@section('content')
<style>
    #toast-container {
        z-index: 99999 !important;
    }
</style>

<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Data Users</h4>
            <button type="button" class="btn btn-primary btn-sm" id="btnAdd" data-bs-toggle="modal" data-bs-target="#userModal">
                Tambah Users
                </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped w-100" id="tabel_users">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah / Edit User -->
<div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="userForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="userModalLabel">Tambah User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="btnCloseModal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="id">

                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" name="name" id="name" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" id="email" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" id="password">
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="text" class="form-control" name="phone" id="phone">
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea class="form-control" name="address" id="address" rows="2"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label">Role</label>
                        <input type="text" class="form-control" name="role" id="role" placeholder="admin / user">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" id="btnCancelModal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btnSave">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function initUsersPage() {
    if (!window.$) {
        setTimeout(initUsersPage, 50);
        return;
    }

    const $ = window.$;
    const token = (typeof API_TOKEN !== 'undefined' && API_TOKEN)
        ? API_TOKEN
        : (window.API_TOKEN || localStorage.getItem('api_token') || localStorage.getItem('token') || '');
    const userModalEl = document.getElementById('userModal');
    let table = null;

    if (window.toastr) {
        window.toastr.options = {
            closeButton: true,
            progressBar: true,
            positionClass: 'toast-top-right',
            timeOut: '4000'
        };
    }

    const notifySuccess = (msg) => {
        if (window.toastr) {
            window.toastr.success(msg);
        } else {
            alert(msg);
        }
    };

    const notifyError = (msg) => {
        if (window.toastr) {
            window.toastr.error(msg);
        } else {
            alert(msg);
        }
    };

    const showModal = () => {
        if (userModalEl && window.bootstrap && window.bootstrap.Modal) {
            window.bootstrap.Modal.getOrCreateInstance(userModalEl).show();
        } else if (userModalEl && typeof $.fn.modal === 'function') {
            $(userModalEl).modal('show');
        } else if (userModalEl) {
            userModalEl.classList.add('show');
            userModalEl.style.display = 'block';
            userModalEl.removeAttribute('aria-hidden');
        }
    };

    const hideModal = () => {
        if (userModalEl && window.bootstrap && window.bootstrap.Modal) {
            window.bootstrap.Modal.getOrCreateInstance(userModalEl).hide();
        } else if (userModalEl && typeof $.fn.modal === 'function') {
            $(userModalEl).modal('hide');
        } else if (userModalEl) {
            userModalEl.classList.remove('show');
            userModalEl.style.display = 'none';
            userModalEl.setAttribute('aria-hidden', 'true');
        }
    };

    $('#btnCloseModal, #btnCancelModal').on('click', function () {
        hideModal();
    });

    $('#btnAdd').on('click', function () {
        $('#userForm')[0].reset();
        $('#id').val('');
        $('#password').prop('required', true);
        $('#userModalLabel').text('Tambah User');
        showModal();
    });

    $('#userForm').on('submit', function (e) {
        e.preventDefault();

        const id = $('#id').val();
        const url = id ? `/api/users/${id}` : '/api/users';
        const method = id ? 'PUT' : 'POST';

        $.ajax({
            url: url,
            method: method,
            data: $(this).serialize(),
            headers: {
                'Authorization': 'Bearer ' + token,
                'Accept': 'application/json'
            },
            success: function (response) {
                hideModal();
                if (table && typeof table.ajax === 'object') {
                    table.ajax.reload(null, false);
                }
                notifySuccess(response.message || 'Data user berhasil disimpan.');
            },
            error: function (xhr) {
                const msg = xhr.responseJSON?.message || 'Gagal menyimpan data user.';
                notifyError(msg);
            }
        });
    });

    if (typeof $.fn.DataTable === 'function') {
        table = $('#tabel_users').DataTable({
            ajax: {
                url: '{{ route("list-users") }}',
                dataSrc: function (json) {
                    if (Array.isArray(json)) return json;
                    if (Array.isArray(json.data)) return json.data;
                    return [];
                },
                method: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + token,
                    'Accept': 'application/json'
                },
                error: function (xhr) {
                    console.error('Error list-users:', xhr.status, xhr.responseText);
                    notifyError('Gagal memuat data users.');
                }
            },
            columns: [
                {
                    data: null,
                    render: function (data, type, row, meta) {
                        return meta.row + 1;
                    }
                },
                { data: 'name', defaultContent: '-' },
                { data: 'email', defaultContent: '-' },
                { data: 'phone', defaultContent: '-' },
                { data: 'address', defaultContent: '-' },
                { data: 'role', defaultContent: '-' },
                {
                    data: null,
                    defaultContent: '',
                    render: function (data, type, row) {
                        return `
                            <div class="d-flex gap-1">
                                <button class="btn btn-sm btn-warning btn-edit" data-id="${row.id}">Edit</button>
                                <button class="btn btn-sm btn-danger btn-delete" data-id="${row.id}">Delete</button>
                            </div>
                        `;
                    }
                }
            ]
        });
    } else {
        console.warn('DataTable belum terpasang di jQuery (DT: false).');
    }

    $('#tabel_users').on('click', '.btn-edit', function () {
        const id = $(this).data('id');

        $.ajax({
            url: `/api/users/${id}`,
            method: 'GET',
            headers: {
                'Authorization': 'Bearer ' + token,
                'Accept': 'application/json'
            },
            success: function (response) {
                const user = response.data ?? response;

                $('#id').val(user.id);
                $('#name').val(user.name);
                $('#email').val(user.email);
                $('#password').val('').prop('required', false);
                $('#phone').val(user.phone);
                $('#address').val(user.address);
                $('#role').val(user.role);

                $('#userModalLabel').text('Edit User');
                showModal();
            },
            error: function () {
                notifyError('Gagal memuat data user.');
            }
        });
    });

    $('#tabel_users').on('click', '.btn-delete', function () {
        const id = $(this).data('id');

        if (!confirm('Yakin ingin menghapus user ini?')) {
            return;
        }

        $.ajax({
            url: `/api/users/${id}`,
            method: 'DELETE',
            headers: {
                'Authorization': 'Bearer ' + token,
                'Accept': 'application/json'
            },
            success: function (response) {
                if (table && typeof table.ajax === 'object') {
                    table.ajax.reload(null, false);
                }
                notifySuccess(response.message || 'Data user berhasil dihapus.');
            },
            error: function (xhr) {
                console.error('Error delete user:', xhr.status, xhr.responseText);
                const msg = xhr.responseJSON?.message || `Gagal menghapus data user (Status ${xhr.status}).`;
                notifyError(msg);
            }
        });
    });
})();
</script>
@endpush