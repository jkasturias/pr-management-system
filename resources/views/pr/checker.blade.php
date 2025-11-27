@extends('layouts.app')
@section('title', 'For Checking')
@section('content')
    <div class="content-wrapper px-10 py-20">

        <!-- PR Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 xl:grid-cols-3 gap-6">
            @forelse ($prs as $pr)
                <div class="bg-white shadow rounded-lg p-4 flex flex-col h-full">
                    <h5 class="text-lg font-bold text-blue-600 mb-2">{{ $pr->pr_no }}</h5>
                    <p class="text-gray-700 mb-1"><strong>Section:</strong> {{ $pr->section }}</p>
                    <p class="text-gray-700 mb-1"><strong>Category:</strong> {{ $pr->category }}</p>

                    <p class="mb-1"><strong>Urgency:</strong>
                        <span
                            class="px-2 py-1 rounded text-sm 
                            {{ $pr->urgency === 'High'
                                ? 'bg-red-500 text-white'
                                : ($pr->urgency === 'Medium'
                                    ? 'bg-yellow-300 text-black'
                                    : 'bg-gray-300 text-gray-700') }}">
                            {{ $pr->urgency }}
                        </span>
                    </p>

                    <p class="text-gray-700 mb-3">
                        <strong>Date Needed:</strong> {{ \Carbon\Carbon::parse($pr->pr_date)->format('Y-m-d') }}
                    </p>

                    <div class="mt-auto flex justify-between items-center space-x-2">
                        <a href="{{ route('pr.show', $pr->id) }}"
                            class="px-3 py-1 border border-blue-600 text-blue-600 rounded hover:bg-blue-50 text-sm">
                            View
                        </a>

                        <button class="px-3 py-1 bg-green-500 text-white rounded text-sm hover:bg-green-600"
                            onclick="openModal('approveModal{{ $pr->id }}')">
                            Approve
                        </button>

                        <button class="px-3 py-1 border border-red-500 text-red-500 rounded text-sm hover:bg-red-50"
                            onclick="openModal('rejectModal{{ $pr->id }}')">
                            Reject
                        </button>
                    </div>
                </div>

                <!-- APPROVE MODAL -->
                <div id="approveModal{{ $pr->id }}"
                    class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 items-center justify-center">

                    <div class="bg-white rounded-lg w-full max-w-md p-6">
                        <form action="{{ route('pr.checker.check', $pr->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="decision" value="approved">

                            <h3 class="text-lg font-semibold text-green-600 mb-4">Approve</h3>
                            <p>Are you sure you want to approve <strong>{{ $pr->pr_no }}</strong>?</p>

                            <div class="mt-4">
                                <label class="block text-sm font-medium mb-1">Comments (optional)</label>
                                <textarea name="comments" rows="2" class="w-full border rounded px-2 py-1"></textarea>
                            </div>

                            <div class="mt-4 flex justify-end space-x-2">
                                <button type="button" class="px-4 py-2 border rounded"
                                    onclick="closeModal('approveModal{{ $pr->id }}')">
                                    Cancel
                                </button>

                                <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">
                                    Yes, Approve
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- REJECT MODAL (FIXED ID) -->
                <div id="rejectModal{{ $pr->id }}"
                    class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 items-center justify-center">

                    <div class="bg-white rounded-lg w-full max-w-md p-6">
                        <form action="{{ route('pr.checker.check', $pr->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="decision" value="rejected">

                            <h3 class="text-lg font-semibold text-red-600 mb-4">Reject PR</h3>
                            <p>Are you sure you want to reject <strong>{{ $pr->pr_no }}</strong>?</p>

                            <div class="mt-4">
                                <label class="block text-sm font-medium mb-1">Reason for rejection</label>
                                <textarea name="comments" rows="2" required class="w-full border rounded px-2 py-1"></textarea>
                            </div>

                            <div class="mt-4 flex justify-end space-x-2">
                                <button type="button" class="px-4 py-2 border rounded"
                                    onclick="closeModal('rejectModal{{ $pr->id }}')">
                                    Cancel
                                </button>

                                <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600">
                                    Yes, Reject
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            @empty
                <div class="col-span-1 md:col-span-2 xl:col-span-3">
                    <div class="bg-blue-50 border border-blue-200 text-blue-700 px-4 py-3 rounded text-center">
                        No approved requisitions to receive at this time.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function openModal(id) {
            const modal = document.getElementById(id);
            modal.classList.remove('hidden');
            modal.classList.add('flex'); // center horizontally + vertically
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }
    </script>
@endpush
