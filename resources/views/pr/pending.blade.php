@extends('layouts.app')
@section('title', 'Approval Queue')
@section('content')
    <div class="p-16 space-y-6">
        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
              <div>
                <h2 class="text-2xl font-extrabold text-gray-900">Approval Queue</h2>
                <p class="text-gray-600 mt-1 max-w-xl">
                    Requests awaiting your approval ({{ $pendingRequisitions->count() }} pending)
                </p>
            </div>
        </div>

    @forelse ($pendingRequisitions as $pr)
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <h5 class="card-title fw-bold">{{ $pr->pr_no }}</h5>
                <p class="mb-2">{{ $pr->description }}</p>

                <div class="text-muted small mb-2">
                    <span>Requested by: {{ $pr->requested_by ?? 'N/A' }}</span> &nbsp; | &nbsp;
                    <span>Department: {{ $pr->section ?? 'N/A' }}</span> &nbsp; | &nbsp;
                    <span>Date: {{ $pr->created_at->format('Y-m-d') }}</span>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <strong>Category:</strong> {{ $pr->category ?? 'N/A' }}
                    </div>

                    <div class="fs-5 fw-bold">
                        ₱{{ number_format($pr->total_amount, 2) }}
                        @php
                            $urgencyColors = ['low' => 'secondary', 'medium' => 'warning', 'high' => 'danger'];
                            $badgeColor = $urgencyColors[$pr->urgency ?? 'low'] ?? 'secondary';
                        @endphp
                        <span class="badge bg-{{ $badgeColor }} text-uppercase ms-2">{{ $pr->urgency }}</span>
                    </div>
                </div>

                <div class="text-end mt-3">
                    <a href="{{ route('pr.show', $pr->id) }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-eye"></i> Review & Decide
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-blue-50 border border-blue-200 text-blue-700 px-4 py-3 rounded text-center">
                No approved requisitions to receive at this time.
            </div>
    @endforelse
</div>
@endsection
