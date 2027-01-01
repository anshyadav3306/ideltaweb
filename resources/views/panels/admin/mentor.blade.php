<x-layouts.admin title="Mentor details">
    <div class="mx-auto max-w-4xl">
        <a href="{{ route('admin.mentors.index') }}" class="text-sm font-semibold text-brand-700 hover:underline">← All mentors</a>

        <section class="mt-4 rounded-2xl border border-line bg-white p-5 sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex min-w-0 items-center gap-4">
                    @if($mentor->user)
                        <x-avatar :name="$mentor->user->name" :photo="$mentor->user->avatar_path" :user-id="$mentor->user->id" size="h-16 w-16" />
                    @endif
                    <div><h2 class="text-2xl font-extrabold text-ink">{{ $mentor->user?->name ?? 'Mentor' }}</h2>
                        <p class="mt-1 break-all text-sm text-muted">{{ $mentor->user?->email }}</p>
                    </div>
                </div>
                <x-status-pill :status="$mentor->verification_status" />
            </div>
            <p class="mt-1 text-sm text-muted">Phone: <span class="font-semibold text-ink">{{ $mentor->user?->phone ?: 'Not provided' }}</span></p>
            <p class="mt-1 text-sm text-muted">Email {{ $mentor->user?->hasVerifiedEmail() ? 'verified' : 'not verified' }}</p>
            @if($mentor->headline)
                <p class="mt-4 font-semibold text-ink">{{ $mentor->headline }}</p>
            @endif
            @if($mentor->about)
                <p class="mt-2 whitespace-pre-line text-sm leading-6 text-muted">{{ $mentor->about }}</p>
            @endif
            <dl class="mt-5 grid gap-4 text-sm sm:grid-cols-2">
                <div><dt class="text-muted">Qualification</dt><dd class="font-semibold text-ink">{{ $mentor->qualification ?: 'Not added' }}</dd></div>
                <div><dt class="text-muted">Teaching experience</dt><dd class="font-semibold text-ink">{{ $mentor->experience_years }} years</dd></div>
                <div class="sm:col-span-2"><dt class="text-muted">Teaching introduction</dt><dd class="mt-1 whitespace-pre-line text-ink">{{ $mentor->about ?: 'Not added' }}</dd></div>
                <div><dt class="text-muted">Teaching modes</dt><dd class="font-semibold text-ink">{{ collect($mentor->modes ?? [])->map(fn ($mode) => $mode === 'home' ? 'Home tuition' : 'Online')->join(', ') ?: 'Not selected' }}</dd></div>
                <div><dt class="text-muted">Home monthly fee</dt><dd class="font-semibold text-ink">{{ $mentor->fee_home_monthly ? '₹'.number_format($mentor->fee_home_monthly) : 'Not added' }}</dd></div>
                <div class="sm:col-span-2"><dt class="text-muted">Areas served</dt><dd class="font-semibold text-ink">{{ $mentor->localities->pluck('name')->join(', ') ?: 'Not added' }}</dd></div>
            </dl>

            @if($mentor->user && auth()->user()->role?->value === 'admin')
                <form method="POST" action="{{ route('admin.accounts.status', $mentor->user) }}" onsubmit="return confirm('Change this mentor account status?')" class="mt-6 rounded-xl bg-[#F6F2FF] p-4">
                    @csrf
                    <input type="hidden" name="status" value="{{ $mentor->user->status === 'active' ? 'suspended' : 'active' }}">
                    <p class="text-sm text-muted">Account access: <span class="font-semibold text-ink">{{ str($mentor->user->status)->title() }}</span>. Suspending removes this mentor from student discovery and blocks existing panel sessions.</p>
                    @if($mentor->user->status === 'active')<label for="mentor-account-reason" class="mt-3 block text-sm font-semibold text-ink">Reason (optional)</label><input id="mentor-account-reason" name="reason" maxlength="500" class="mt-1 min-h-11 w-full rounded-xl border border-line px-3 text-sm" placeholder="Internal account note">@endif
                    <button class="mt-3 min-h-11 rounded-xl {{ $mentor->user->status === 'active' ? 'bg-[#2A0F63] text-white' : 'border border-brand-600 text-brand-700' }} px-4 text-sm font-semibold hover:opacity-90">{{ $mentor->user->status === 'active' ? 'Suspend mentor account' : 'Reactivate mentor account' }}</button>
                </form>
            @endif

            <h3 class="mt-6 font-bold text-ink">Subjects and class levels</h3>
            <ul class="mt-2 space-y-1 text-sm text-muted">
                @forelse($assignments as $item)
                    <li>{{ $item->subject }} · {{ $item->class_level }}{{ $item->board ? ' · '.$item->board : '' }}{{ $item->stream ? ' · '.$item->stream : '' }}</li>
                @empty
                    <li>No subjects added.</li>
                @endforelse
            </ul>
            <h3 class="mt-6 font-bold text-ink">Online session fees</h3>
            <ul class="mt-2 space-y-1 text-sm text-muted">
                @forelse($mentor->rates as $rate)<li>{{ $rate->duration_minutes }} minutes · ₹{{ number_format($rate->fee_inr) }}</li>@empty<li>No online fees added.</li>@endforelse
            </ul>
            <h3 class="mt-6 font-bold text-ink">Weekly availability</h3>
            <ul class="mt-2 space-y-1 text-sm text-muted">
                @forelse($availability as $slot)
                    <li>{{ [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday'][$slot->weekday] ?? 'Day' }} · {{ \Illuminate\Support\Carbon::parse($slot->start_time)->format('g:i A') }}–{{ \Illuminate\Support\Carbon::parse($slot->end_time)->format('g:i A') }}</li>
                @empty<li>No regular schedule added.</li>@endforelse
            </ul>
        </section>

        <section class="mt-6 rounded-2xl border border-line bg-white p-5 sm:p-6">
            <h3 class="text-lg font-bold text-ink">Documents</h3>
            <p class="mt-1 text-sm text-muted">Open each submitted document before recording a review.</p>
            <div class="mt-4 divide-y divide-line">
                @forelse($mentor->documents as $document)
                    @php($extension = strtolower(pathinfo($document->file_path, PATHINFO_EXTENSION)))
                    <div class="space-y-3 py-4">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <p class="font-semibold text-ink">{{ str($document->type)->replace('_', ' ')->title() }}</p>
                                <a href="{{ route('admin.documents.show', $document) }}" target="_blank" rel="noopener noreferrer"
                                    class="text-sm font-semibold text-brand-700 underline">Open document in a new tab</a>
                            </div>
                            <x-status-pill :status="$document->status" />
                            @if($document->status === 'pending')
                                <form method="POST" action="{{ route('admin.documents.review', $document) }}" class="flex gap-2">
                                    @csrf
                                    <button name="status" value="approved" class="min-h-11 rounded-xl bg-brand-600 px-3 text-sm font-semibold text-white">Approve</button>
                                    <button name="status" value="rejected" class="min-h-11 rounded-xl border border-brand-600 px-3 text-sm font-semibold text-brand-700">Reject</button>
                                </form>
                            @endif
                        </div>
                        <div class="overflow-hidden rounded-xl border border-line bg-[#F6F2FF]">
                            @if($extension === 'pdf')
                                <iframe src="{{ route('admin.documents.show', $document) }}" title="{{ str($document->type)->replace('_', ' ')->title() }} PDF preview" loading="lazy" class="h-[min(70vh,48rem)] w-full bg-white"></iframe>
                            @elseif(in_array($extension, ['jpg', 'jpeg', 'png'], true))
                                <img src="{{ route('admin.documents.show', $document) }}" alt="Uploaded {{ str($document->type)->replace('_', ' ') }} document" loading="lazy" decoding="async" class="mx-auto max-h-[70vh] max-w-full object-contain">
                            @else
                                <p class="p-4 text-sm text-muted">This file type cannot be previewed.</p>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-muted">No documents submitted.</p>
                @endforelse
            </div>
        </section>

        @if(in_array($mentor->verification_status, ['pending', 'changes_requested'], true))
            <section class="mt-6 rounded-2xl border border-line bg-white p-5 sm:p-6">
                <h3 class="text-lg font-bold text-ink">Application decision</h3>
                <p class="mt-1 text-sm text-muted">A profile can be approved without documents. Show the iDelta Verified badge only after identity and qualification documents are approved.</p>
                <form method="POST" action="{{ route('admin.mentors.decide', $mentor) }}" class="mt-4 space-y-4">
                    @csrf
                    <div>
                        <label for="decision" class="block text-sm font-semibold text-ink">Decision</label>
                        <select id="decision" name="decision" required class="mt-1 min-h-11 w-full rounded-xl border border-line bg-white px-3">
                            <option value="">Choose a decision</option>
                            <option value="approved">Approve</option>
                            <option value="changes_requested">Request changes</option>
                            <option value="rejected">Reject</option>
                        </select>
                    </div>
                    <div>
                        <label for="reason" class="block text-sm font-semibold text-ink">Reason for changes or rejection</label>
                        <textarea id="reason" name="reason" maxlength="1000" rows="3"
                            class="mt-1 w-full rounded-xl border border-line p-3">{{ old('reason') }}</textarea>
                    </div>
                    <button class="min-h-11 rounded-xl bg-brand-600 px-5 text-sm font-semibold text-white hover:bg-brand-700">Save decision</button>
                </form>
            </section>
        @endif
    </div>
</x-layouts.admin>
