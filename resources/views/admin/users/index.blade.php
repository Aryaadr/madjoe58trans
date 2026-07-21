@extends('layouts.app')

@section('title', 'Kelola User - Admin')

@section('content')
<style>
    .admin-section {
        background: #FFFFFF;
        min-height: 80vh;
        padding: 30px 0;
    }

    /* ============================================
       HEADER
       ============================================ */
    .admin-header {
        background: #FFFFFF;
        padding: 20px 25px;
        margin-bottom: 25px;
        border-radius: 15px;
        border: 1px solid #E0E0E0;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
    }

    .admin-header h2 {
        color: #333333;
        font-weight: 700;
        font-size: 1.8rem;
        margin: 0;
    }

    .admin-header h2 i {
        color: #DC143C;
        margin-right: 12px;
    }

    .admin-header h2 span {
        color: #DC143C;
    }

    .admin-header p {
        color: #888888;
        font-size: 0.95rem;
        margin-top: 5px;
    }

    /* ============================================
       BUTTON
       ============================================ */
    .btn-back {
        background: transparent;
        color: #DC143C;
        border: 2px solid #DC143C;
        padding: 10px 25px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        font-size: 0.9rem;
    }

    .btn-back:hover {
        background: rgba(220, 20, 60, 0.05);
        color: #DC143C;
        transform: translateY(-2px);
    }

    /* ============================================
       TABLE
       ============================================ */
    .table-wrapper {
        background: #FFFFFF;
        border: 1px solid #E0E0E0;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
    }

    .table-custom {
        margin: 0;
        width: 100%;
        border-collapse: collapse;
    }

    .table-custom thead {
        background: linear-gradient(135deg, #8B0000, #DC143C);
    }

    .table-custom thead th {
        color: #FFFFFF;
        font-weight: 700;
        padding: 14px 18px;
        border: none;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        text-align: left;
        white-space: nowrap;
    }

    .table-custom thead th.text-center {
        text-align: center;
    }

    .table-custom thead th i {
        margin-right: 8px;
        opacity: 0.8;
    }

    .table-custom tbody tr {
        border-bottom: 1px solid #F0F0F0;
        transition: all 0.3s ease;
    }

    .table-custom tbody tr:last-child {
        border-bottom: none;
    }

    .table-custom tbody tr:hover {
        background: #F8F9FA;
    }

    .table-custom tbody td {
        padding: 12px 18px;
        color: #333333;
        vertical-align: middle;
        font-size: 0.9rem;
    }

    .table-custom .user-id {
        color: #888888;
        font-weight: 600;
        text-align: center;
        width: 50px;
    }

    .table-custom .user-name {
        color: #DC143C;
        font-weight: 700;
        font-size: 0.95rem;
    }

    .table-custom .user-email {
        color: #333333;
    }

    .table-custom .user-phone {
        color: #666666;
    }

    .badge-role {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-block;
        text-align: center;
    }

    .badge-admin {
        background: #F8D7DA;
        color: #721C24;
        border: 1px solid #DC3545;
    }

    .badge-user {
        background: #D4EDDA;
        color: #155724;
        border: 1px solid #28A745;
    }

    .btn-action {
        padding: 5px 14px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        border: none;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        cursor: pointer;
    }

    .btn-action:hover {
        transform: scale(1.05);
    }

    .btn-edit {
        background: linear-gradient(135deg, #8B0000, #DC143C);
        color: #FFFFFF;
    }

    .btn-edit:hover {
        background: #6b0000;
        color: #FFFFFF;
    }

    .btn-delete {
        background: #DC3545;
        color: #FFFFFF;
    }

    .btn-delete:hover {
        background: #B02A37;
        color: #FFFFFF;
    }

    .action-group {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        justify-content: center;
    }

    .alert-success-custom {
        background: #D4EDDA;
        border: 1px solid #28A745;
        color: #155724;
        border-radius: 10px;
        padding: 15px 20px;
        margin-bottom: 20px;
    }

    .alert-success-custom i {
        margin-right: 10px;
    }

    .alert-danger-custom {
        background: #F8D7DA;
        border: 1px solid #DC3545;
        color: #721C24;
        border-radius: 10px;
        padding: 15px 20px;
        margin-bottom: 20px;
    }

    .alert-danger-custom i {
        margin-right: 10px;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }

    .empty-state i {
        font-size: 3.5rem;
        color: #DC143C;
        opacity: 0.4;
        display: block;
        margin-bottom: 15px;
    }

    .empty-state h4 {
        color: #333333;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .empty-state p {
        color: #888888;
    }

    .pagination-custom {
        margin-top: 25px;
        display: flex;
        justify-content: center;
    }

    .pagination-custom .page-link {
        background: #FFFFFF;
        border: 1px solid #E0E0E0;
        color: #666666;
        border-radius: 8px;
        margin: 0 4px;
        padding: 8px 16px;
        transition: all 0.3s ease;
    }

    .pagination-custom .page-link:hover {
        background: rgba(220, 20, 60, 0.05);
        color: #DC143C;
        border-color: #DC143C;
    }

    .pagination-custom .page-item.active .page-link {
        background: linear-gradient(135deg, #8B0000, #DC143C);
        border-color: #DC143C;
        color: #FFFFFF;
    }

    @media (max-width: 768px) {
        .admin-header {
            padding: 15px 18px;
        }
        .admin-header h2 {
            font-size: 1.3rem;
        }
        .table-wrapper {
            border-radius: 10px;
        }
        .table-custom thead th,
        .table-custom tbody td {
            padding: 8px 10px;
            font-size: 0.7rem;
        }
        .btn-action {
            padding: 4px 10px;
            font-size: 0.65rem;
        }
        .badge-role {
            padding: 3px 10px;
            font-size: 0.65rem;
        }
        .btn-back {
            padding: 6px 15px;
            font-size: 0.75rem;
        }
        .action-group {
            flex-direction: column;
            gap: 4px;
        }
    }
</style>

<section class="admin-section">
    <div class="container">
        <!-- ============================================
             HEADER
             ============================================ -->
        <div class="admin-header">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h2>
                        <i class="fas fa-users"></i> Kelola <span>User</span>
                    </h2>
                    <p>
                        <i class="fas fa-database" style="color: #DC143C;"></i> 
                        Total: <strong style="color: #DC143C;">{{ $users->total() }}</strong> user
                    </p>
                </div>
                <a href="{{ route('admin.dashboard') }}" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>

        <!-- ============================================
             ALERT
             ============================================ -->
        @if(session('success'))
            <div class="alert alert-success-custom alert-dismissible fade show">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger-custom alert-dismissible fade show">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- ============================================
             TABLE
             ============================================ -->
        <div class="table-wrapper">
            <div class="table-responsive">
                <table class="table table-custom">
                    <thead>
                        <tr>
                            <th style="text-align: center; width: 50px;">ID</th>
                            <th><i class="fas fa-user"></i> Nama</th>
                            <th><i class="fas fa-envelope"></i> Email</th>
                            <th><i class="fas fa-phone"></i> No. Telepon</th>
                            <th style="text-align: center;"><i class="fas fa-user-tag"></i> Role</th>
                            <th style="text-align: center; width: 160px;"><i class="fas fa-cog"></i> Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                        <tr>
                            <td class="user-id">#{{ $user->id }}</td>
                            <td><span class="user-name">{{ $user->name }}</span></td>
                            <td class="user-email">{{ $user->email }}</td>
                            <td class="user-phone">{{ $user->phone ?? '-' }}</td>
                            <td style="text-align: center;">
                                <span class="badge-role {{ $user->role == 'admin' ? 'badge-admin' : 'badge-user' }}">
                                    {{ ucfirst($user->role ?? 'User') }}
                                </span>
                            </td>
                            <td style="text-align: center;">
                                <div class="action-group">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="btn-action btn-edit">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    @if($user->id != auth()->id())
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-action btn-delete" onclick="return confirm('Yakin hapus user {{ $user->name }}?')">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <i class="fas fa-users-slash"></i>
                                    <h4>Belum ada user</h4>
                                    <p>Belum ada user yang terdaftar</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ============================================
             PAGINATION
             ============================================ -->
        <div class="pagination-custom">
            {{ $users->links() }}
        </div>
    </div>
</section>
@endsection