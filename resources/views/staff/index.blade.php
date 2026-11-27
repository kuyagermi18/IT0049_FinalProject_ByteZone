
@extends('layouts.app')

@section('title', 'Staff')
@section('page-title', 'Staff Management')

@section('content')

<div class="page-heading d-flex flex-wrap justify-content-between align-items-end gap-3">
    <div>
        <div class="text-uppercase fw-bold mb-2" style="font-size:10px;letter-spacing:2px;color:#4776ff;">
            ACCESS CONTROL / TEAM DIRECTORY
        </div>
        <h1>Staff Management</h1>
        <p>Manage BYTEZONE employee accounts and staff access.</p>
    </div>

    <a href="{{ route('staff.create') }}" class="btn btn-primary rounded-3 px-4 py-2">
        <i class="bi bi-person-plus me-2"></i>Add Staff
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6">
        <div class="content-card h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="staff-stat-icon" style="background:#edf2ff;color:#4776ff;">
                    <i class="bi bi-people"></i>
                </div>
                <div>
                    <div class="text-secondary" style="font-size:12px;">Total Staff Accounts</div>
                    <div class="fw-bold fs-4">{{ $staff->count() }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6">
        <div class="content-card h-100">
            <div class="d-flex align-items-center gap-3">
                <div class="staff-stat-icon" style="background:#eafaf3;color:#18a66a;">
                    <i class="bi bi-shield-check"></i>
                </div>
                <div>
                    <div class="text-secondary" style="font-size:12px;">Active Account</div>
                    <div class="fw-bold fs-4"> {{ $staff->count() }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="content-card">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h5 class="fw-bold mb-1">Team Directory</h5>
            <p class="text-secondary mb-0" style="font-size:12px;">Registered staff accounts and their details.</p>
        </div>

        <div class="position-relative" style="width:100%;max-width:280px;">
            <i class="bi bi-search position-absolute" style="left:13px;top:50%;transform:translateY(-50%);color:#9298a8;"></i>
            <input type="text" id="staffSearch" class="form-control rounded-3 ps-5"
                   placeholder="Search staff..." style="font-size:12px;min-height:42px;">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table align-middle staff-table mb-0">
            <thead>
                <tr>
                    <th>STAFF MEMBER</th>
                    <th>USERNAME</th>
                    <th>DATE JOINED</th>
                    <th>ACCOUNT</th>
                    <th class="text-end">ACTIONS</th>
                </tr>
            </thead>
            <tbody>

                @forelse ($staff as $member)
                    <tr class="staff-row">
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                @if ($member->avatar)
                                    <img src="{{ asset('storage/' . $member->avatar) }}"
                                         alt="{{ $member->full_name }}" class="staff-avatar">
                                @else
                                    <div class="staff-avatar staff-avatar-placeholder">
                                        {{ strtoupper(substr(trim($member->full_name), 0, 1)) }}
                                    </div>
                                @endif

                                <div>
                                    <div class="fw-semibold text-dark staff-name">{{ $member->full_name }}</div>
                                    <div class="text-secondary" style="font-size:11px;">
                                        Staff #{{ str_pad($member->id, 4, '0', STR_PAD_LEFT) }}
                                    </div>
                                </div>
                            </div>
                        </td>

                        <td class="staff-username text-secondary">
                            <i class="bi bi-at me-1"></i>{{ $member->username }}
                        </td>

                        <td>
                            <span class="text-secondary" style="font-size:12px;">
                                {{ $member->created_at->format('M d, Y') }}
                            </span>
                        </td>

                        <td>
                            @if ($member->id === auth()->id())
                                <span class="staff-status status-current">Your Account</span>
                            @else
                                <span class="staff-status status-active">
                                    <span></span>Active
                                </span>
                            @endif
                        </td>

                        <td>
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('staff.show', $member) }}"
                                   class="action-btn action-view" title="View Staff">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('staff.edit', $member) }}"
                                   class="action-btn action-edit" title="Edit Staff">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('staff.destroy', $member) }}" method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this staff account?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="action-btn action-delete"
                                            {{ $member->id === auth()->id() ? 'disabled' : '' }}
                                            title="{{ $member->id === auth()->id() ? 'You cannot delete your own account' : 'Delete Staff' }}">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <div class="empty-icon mb-3"><i class="bi bi-people"></i></div>
                            <h6 class="fw-bold">No staff accounts yet</h6>
                            <p class="text-secondary small mb-3">Add your first staff account to get started.</p>
                            <a href="{{ route('staff.create') }}" class="btn btn-primary btn-sm rounded-3 px-3">
                                <i class="bi bi-person-plus me-1"></i>Add Staff
                            </a>
                        </td>
                    </tr>
                @endforelse

                <tr id="noStaffResults" style="display:none;">
                    <td colspan="5" class="text-center py-4 text-secondary">
                        <i class="bi bi-search me-2"></i>No matching staff found.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-between flex-wrap gap-2 mt-4">
        <span class="text-secondary" style="font-size:11px;">Showing {{ $staff->count() }} staff account(s)</span>
        <span class="text-secondary" style="font-size:11px;">BYTEZONE TEAM DIRECTORY</span>
    </div>
</div>

<style>
    .staff-stat-icon {
        width:46px;height:46px;display:grid;place-items:center;
        border-radius:12px;font-size:20px;flex-shrink:0;
    }
    .staff-table thead th {
        padding:14px 12px;color:#9298a8;background:#f8f9fc;
        border-bottom:1px solid #eaebf1;font-size:10px;font-weight:700;
        letter-spacing:1px;white-space:nowrap;
    }
    .staff-table tbody td {
        padding:15px 12px;border-bottom:1px solid #f0f1f5;font-size:12px;
    }
    .staff-table tbody tr:last-child td { border-bottom:none; }
    .staff-row:hover { background:#fafbff; }
    .staff-avatar {
        width:43px;height:43px;border-radius:12px;object-fit:cover;
        border:1px solid #eaebf1;flex-shrink:0;
    }
    .staff-avatar-placeholder {
        display:grid;place-items:center;background:#edf2ff;color:#4776ff;
        font-size:16px;font-weight:700;
    }
    .staff-status {
        display:inline-flex;align-items:center;gap:7px;padding:6px 10px;
        border-radius:20px;font-size:10px;font-weight:600;white-space:nowrap;
    }
    .status-active { color:#168657;background:#eafaf3; }
    .status-active span { width:6px;height:6px;border-radius:50%;background:#18a66a; }
    .status-current { color:#4776ff;background:#edf2ff; }
    .action-btn {
        width:32px;height:32px;display:inline-grid;place-items:center;
        border:1px solid #e9eaf0;border-radius:8px;background:white;
        font-size:13px;text-decoration:none;transition:.2s;cursor:pointer;
    }
    .action-view { color:#4776ff; }
    .action-edit { color:#d18a27; }
    .action-delete { color:#dc4b5a; }
    .action-view:hover { background:#edf2ff; }
    .action-edit:hover { background:#fff6e9; }
    .action-delete:hover { background:#fff0f1; }
    .action-btn:disabled { opacity:.35;cursor:not-allowed; }
    .empty-icon { color:#9aabd8;font-size:35px; }
</style>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('staffSearch');
    const rows = document.querySelectorAll('.staff-row');
    const noResults = document.getElementById('noStaffResults');

    input.addEventListener('input', function () {
        const query = this.value.toLowerCase().trim();
        let count = 0;

        rows.forEach(row => {
            const name = row.querySelector('.staff-name')?.textContent || '';
            const username = row.querySelector('.staff-username')?.textContent || '';
            const match = (name + ' ' + username).toLowerCase().includes(query);

            row.style.display = match ? '' : 'none';
            if (match) count++;
        });

        noResults.style.display = count === 0 && rows.length > 0 ? '' : 'none';
    });
});
</script>
@endpush
