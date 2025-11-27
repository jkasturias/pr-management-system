@extends('layouts.app')
@section('title', 'Final Approvals')

@section('content')
    <div class="px-10 py-16">

        <div class="grid grid-cols-1 md:grid-cols-3 xl:grid-cols-3 gap-6">
            @forelse ($prs as $pr)
                <div class="bg-white shadow rounded-lg p-4 flex flex-col h-full">
                    <h5 class="text-lg font-bold text-blue-600 mb-2">{{ $pr->pr_no }}</h5>
                    <p class="text-gray-700 mb-1"><strong>Section:</strong> {{ $pr->section }}</p>
                    <p class="text-gray-700 mb-1"><strong>Category:</strong> {{ $pr->category }}</p>
                    <p class="mb-1"><strong>Urgency:</strong>
                        <span
                            class="px-2 py-1 rounded text-sm {{ $pr->urgency === 'High' ? 'bg-red-500 text-white' : ($pr->urgency === 'Medium' ? 'bg-yellow-300 text-black' : 'bg-gray-300 text-gray-700') }}">
                            {{ $pr->urgency }}
                        </span>
                    </p>
                    <p class="text-gray-700 mb-3"><strong>Date Needed:</strong>
                        {{ \Carbon\Carbon::parse($pr->pr_date)->format('Y-m-d') }}</p>

                    <div class="mt-auto flex justify-between items-center space-x-2">
                        <a href="{{ route('pr.show', $pr->id) }}"
                            class="px-3 py-1 border border-blue-600 text-blue-600 rounded hover:bg-blue-50 text-sm">View</a>

                        @php
                            $user = auth()->user();
                            $showActions = false;
                            if (in_array($user->role, ['superadmin', 'final_approver'])) {
                                $showActions = true;
                            } elseif ($user->role === 'approver') {
                                $assignedSections = $user->sectionUsers()->pluck('section')->toArray();
                                if (in_array($pr->section, $assignedSections)) {
                                    $showActions = true;
                                }
                            }
                        @endphp

                        @if ($showActions)
                            <button onclick="openModal('approveModal{{ $pr->id }}')"
                                class="px-3 py-1 bg-green-500 text-white rounded text-sm hover:bg-green-600">Approve</button>
                            <button onclick="openModal('rejectModal{{ $pr->id }}')"
                                class="px-3 py-1 border border-red-500 text-red-500 rounded text-sm hover:bg-red-50">Reject</button>
                        @endif
                    </div>
                </div>

                <!-- Approve Modal -->
                <div id="approveModal{{ $pr->id }}" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50">
                    <div class="flex items-center justify-center h-full">
                        <div class="bg-white rounded-lg w-full max-w-sm p-4 shadow-xl text-sm">
                            <p class="mt-2">
                                Are you sure you want to <span class="font-bold">APPROVE</span> PR <span
                                    class="font-bold">{{ $pr->pr_no }}</span>?
                            </p>

                            <form method="POST" action="{{ route('pr.final', $pr->id) }}" class="mt-3">
                                @csrf
                                <input type="hidden" name="decision" value="approved">

                                <label class="block text-xs font-medium mb-1">Comments (optional)</label>
                                <textarea name="comments" class="w-full border rounded p-1 text-xs"></textarea>

                                <div class="mt-3 flex justify-end gap-2">
                                    <button type="button" onclick="closeModal('approveModal{{ $pr->id }}')"
                                        class="px-3 py-1 border border-blue-600 text-blue-600 rounded hover:bg-blue-50 text-sm">Cancel</button>
                                    <button type="submit"
                                        class="px-3 py-1 bg-green-500 text-white rounded text-sm hover:bg-green-600">Yes,
                                        Approve</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Reject Modal -->
                <div id="rejectModal{{ $pr->id }}" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50">
                    <div class="flex items-center justify-center h-full">
                        <div class="bg-white rounded-lg w-full max-w-sm p-4 shadow-xl text-sm">
                            <h3 class="text-base font-semibold text-red-700">Reject PR</h3>
                            <p class="mt-2">
                                Are you sure you want to reject PR <span class="font-bold">{{ $pr->pr_no }}</span>?
                            </p>

                            <form method="POST" action="{{ route('pr.final', $pr->id) }}" class="mt-3">
                                @csrf
                                <input type="hidden" name="decision" value="rejected">

                                <label class="block text-xs font-medium mb-1">Reason for rejection</label>
                                <textarea name="comments" required class="w-full border rounded p-1 text-xs"></textarea>

                                <div class="mt-3 flex justify-end gap-2">
                                    <button type="button" onclick="closeModal('rejectModal{{ $pr->id }}')"
                                        class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300 text-xs">Cancel</button>
                                    <button type="submit"
                                        class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 text-xs">Yes,
                                        Reject</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>


            @empty
                <div class="col-span-3">
                    <div class="text-center bg-blue-50 border border-blue-200 text-blue-700 p-2 rounded text-sm">
                        No requisitions for final approval.
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    @push('scripts')
        <script>
            function openModal(id) {
                document.getElementById(id).classList.remove('hidden');
            }

            function closeModal(id) {
                document.getElementById(id).classList.add('hidden');
            }
        </script>
    @endpush
@endsection
