@extends('layouts.app')
@section('title', 'Receive Purchase Requisitions')
@section('content')

    <div class="content-wrapper px-10 py-20">
        {{-- PR Cards --}}
        <div class="space-y-6">
            @forelse ($readyToReceive as $pr)
                <div class="bg-white shadow rounded-lg p-6">
                    {{-- PR Header --}}
                    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-4 gap-2">
                        <h5 class="text-lg font-bold">{{ $pr->pr_no }}</h5>
                        <div class="text-gray-500 text-sm">
                            Requested by: {{ $pr->requested_by ?? 'N/A' }} &nbsp; | &nbsp;
                            Department: {{ $pr->user->department ?? 'N/A' }} &nbsp; | &nbsp;
                            Section: {{ $pr->section ?? 'N/A' }} &nbsp; | &nbsp;
                            Date: {{ $pr->created_at->format('Y-m-d') }}
                        </div>
                    </div>

                    {{-- Description --}}
                    <p class="text-gray-700 mb-4">{{ $pr->description }}</p>

                    {{-- Category & Amount --}}
                    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-3">
                        <div class="text-gray-700">
                            <span class="font-semibold">Category:</span> {{ $pr->category ?? 'N/A' }}
                        </div>

                        <div class="text-right text-lg font-bold text-gray-900 flex items-center justify-end gap-2">
                            ₱{{ number_format($pr->total_amount, 2) }}
                            @php
                                $urgencyColors = [
                                    'low' => 'bg-gray-300 text-gray-800',
                                    'medium' => 'bg-yellow-200 text-yellow-800',
                                    'high' => 'bg-red-200 text-red-800',
                                ];
                                $badgeColor = $urgencyColors[$pr->urgency ?? 'low'] ?? 'bg-gray-300 text-gray-800';
                            @endphp
                            <span class="px-2 py-1 rounded text-xs font-semibold {{ $badgeColor }} uppercase">
                                {{ $pr->urgency ?? 'Low' }}
                            </span>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="flex flex-col md:flex-row md:justify-end gap-3 mt-4">
                        <form action="{{ route('pr.receive.update', $pr->id) }}" method="POST" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                class="bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-4 py-2 rounded flex items-center gap-2">
                                <i class="bi bi-check2-circle"></i> Mark as Received
                            </button>
                        </form>

                        <a href="{{ route('pr.show', $pr->id) }}"
                            class="border border-gray-300 hover:bg-gray-100 text-gray-700 text-sm font-semibold px-4 py-2 rounded flex items-center gap-2">
                            <i class="bi bi-eye"></i> View Details
                        </a>
                    </div>
                </div>
            @empty
                <div class="bg-blue-50 border border-blue-200 text-blue-700 px-4 py-3 rounded text-center">
                    No approved requisitions to receive at this time.
                </div>
            @endforelse
        </div>
    </div>

@endsection
