{{-- resources/views/loans/partials/table.blade.php --}}
<div class="table-responsive">
    <table class="table table-bordered card-table table-vcenter text-nowrap datatable">
        <thead class="thead-light">

            <th class="align-middle text-center w-1">#</th>
            <th class="align-middle text-center">{{ __('Employee') }}</th>
            <th class="align-middle text-center">{{ __('Loan Type') }}</th>
            <th class="align-middle text-center">{{ __('Amount') }}</th>
            <th class="align-middle text-center">{{ __('Interest') }}</th>
            <th class="align-middle text-center">{{ __('Period') }}</th>
            <th class="align-middle text-center">{{ __('Monthly') }}</th>
            <th class="align-middle text-center">{{ __('Paid') }}</th>
            <th class="align-middle text-center">{{ __('Balance') }}</th>
            <th class="align-middle text-center">{{ __('Status') }}</th>
            <th class="align-middle text-center">{{ __('Actions') }}</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($loans as $loan)

            <td class="align-middle text-center">
                <span class="text-muted">{{ $loop->iteration }}</span>
            </td>
            <td class="align-middle">
                <div class="d-flex align-items-center">
                    <div class="avatar me-2 bg-primary-lt">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <circle cx="12" cy="7" r="4" />
                            <path d="M5.5 21v-2a4 4 0 0 1 4 -4h5a4 4 0 0 1 4 4v2" />
                        </svg>
                    </div>
                    <div>
                        <div class="fw-bold">{{ $loan->employee->full_name }}</div>
                        <div class="text-muted small">{{ $loan->employee->employee_code }}</div>
                    </div>
                </div>
            </td>
            <td class="align-middle">
                <div class="fw-bold">{{ $loan->loanType->name ?? 'N/A' }}</div>
                @if($loan->loanType)
                    <div class="text-muted small">{{ $loan->loanType->code }}</div>
                @endif
            </td>
            <td class="align-middle text-end">
                <strong>{{ number_format($loan->amount, 2) }}</strong>
            </td>
            <td class="align-middle text-center">
                <span class="badge bg-info">{{ $loan->interest_rate }}%</span>
            </td>
            <td class="align-middle text-center">
                {{ $loan->repayment_period }} months
            </td>
            <td class="align-middle text-end">
                {{ number_format($loan->monthly_installment, 2) }}
            </td>
            <td class="align-middle text-center">
                @php
                    $paidAmount = $loan->total_repayable - $loan->remaining_balance;
                    $paidPercent = ($paidAmount / $loan->total_repayable) * 100;
                @endphp
                <div class="progress" style="height: 6px;">
                    <div class="progress-bar bg-success" style="width: {{ $paidPercent }}%"></div>
                </div>
                <small class="text-muted">{{ number_format($paidAmount, 0) }} / {{ number_format($loan->total_repayable, 0) }}</small>
            </td>
            <td class="align-middle text-end">
                <strong class="text-warning">{{ number_format($loan->remaining_balance, 2) }}</strong>
            </td>
            <td class="align-middle text-center">
                @if($loan->status == 'pending')
                    <span class="badge bg-warning">Pending</span>
                @elseif($loan->status == 'approved')
                    <span class="badge bg-info">Approved</span>
                @elseif($loan->status == 'disbursed')
                    <span class="badge bg-success">Disbursed</span>
                @elseif($loan->status == 'completed')
                    <span class="badge bg-secondary">Completed</span>
                @elseif($loan->status == 'defaulted')
                    <span class="badge bg-danger">Defaulted</span>
                @endif
            </td>
            <td class="align-middle text-center">
                <div class="btn-group">
                    <button class="btn btn-sm btn-info" onclick="viewLoan('{{ $loan->uuid }}')" title="View Details">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <circle cx="12" cy="12" r="2" />
                            <path d="M22 12c-2.667 4.667 -6 7 -10 7s-7.333 -2.333 -10 -7c2.667 -4.667 6 -7 10 -7s7.333 2.333 10 7" />
                        </svg>
                    </button>

                    @if(in_array($loan->status, ['pending', 'approved']))
                        <button class="btn btn-sm btn-primary" onclick="editLoan('{{ $loan->uuid }}')" title="Edit">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M9 7h-3a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2-2v-3" />
                                <path d="M9 15h3l8.5 -8.5a1.5 1.5 0 0 0 -3 -3l-8.5 8.5v3" />
                            </svg>
                        </button>
                    @endif

                    @if($loan->status == 'pending')
                        <button class="btn btn-sm btn-success" onclick="approveLoan('{{ $loan->uuid }}')" title="Approve">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M5 12l5 5l10 -10" />
                            </svg>
                        </button>
                    @endif

                    @if($loan->status == 'approved')
                        <button class="btn btn-sm btn-primary" onclick="disburseLoan('{{ $loan->uuid }}')" title="Disburse">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M7 12h10" />
                                <path d="M12 7v10" />
                            </svg>
                        </button>
                    @endif

                    @if(in_array($loan->status, ['pending', 'approved']))
                        <button class="btn btn-sm btn-danger" onclick="deleteLoan('{{ $loan->uuid }}')" title="Delete">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <line x1="4" y1="7" x2="20" y2="7" />
                                <line x1="10" y1="11" x2="10" y2="17" />
                                <line x1="14" y1="11" x2="14" y2="17" />
                                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                            </svg>
                        </button>
                    @endif
                </div>
            </td>
        </tr>
        @empty
        <tr>
            <td class="align-middle text-center" colspan="11">
                <div class="empty">
                    <div class="empty-header">No loans found</div>
                    <p class="empty-title">Try adjusting your search or filter to find what you're looking for</p>
                    <div class="empty-action">
                        <a href="{{ route('loans.create') }}" class="btn btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <line x1="12" y1="5" x2="12" y2="19" />
                                <line x1="5" y1="12" x2="19" y2="12" />
                            </svg>
                            Add your first loan
                        </a>
                    </div>
                </div>
            </td>
        </tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="card-footer d-flex align-items-center">
    <p class="m-0 text-secondary d-none d-sm-block">
        Showing <span>{{ $loans->firstItem() }}</span> to <span>{{ $loans->lastItem() }}</span> of <span>{{ $loans->total() }}</span> entries
    </p>
    <ul class="pagination m-0 ms-auto">
        {{ $loans->links() }}
    </ul>
</div>
