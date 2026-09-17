{{-- Document thread — styled to match show.blade.php --}}
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-sky-600 to-cyan-600">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 bg-white/20 rounded-xl flex items-center justify-center shrink-0">
                <i class="fa-solid fa-comments text-white text-base"></i>
            </div>
            <div>
                <h2 class="text-base font-semibold text-white">Document Thread</h2>
                <p class="text-sky-200 text-xs mt-0.5">Files shared on this ticket</p>
            </div>
        </div>
    </div>

    <div class="p-5 space-y-3">
        @forelse ($ticket->documents as $document)
            @php
                $ext = strtolower($document->file_type ?? pathinfo($document->file_name, PATHINFO_EXTENSION));
                $iconCls = match (true) {
                    in_array($ext, ['dwg', 'dxf']) => 'fa-file-pen text-violet-500',
                    $ext === 'pdf' => 'fa-file-pdf text-red-500',
                    in_array($ext, ['jpg', 'jpeg', 'png']) => 'fa-file-image text-blue-500',
                    default => 'fa-file text-slate-400',
                };
                $label = $ext !== '' ? strtoupper($ext) : 'FILE';
                $bytes = (int) $document->file_size;
                $size =
                    $bytes >= 1048576
                        ? round($bytes / 1048576, 2) . ' MB'
                        : ($bytes >= 1024
                            ? round($bytes / 1024, 1) . ' KB'
                            : $bytes . ' B');
                $isMine = $document->uploaded_by === auth()->id();
            @endphp

            <div class="flex {{ $isMine ? 'justify-end' : 'justify-start' }}">
                <div class="max-w-[75%] space-y-1">

                    {{-- Sender + timestamp --}}
                    <div class="flex items-center gap-1.5 {{ $isMine ? 'flex-row-reverse' : '' }}">
                        <div class="w-6 h-6 rounded-full bg-slate-200 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-user text-slate-500 text-[10px]"></i>
                        </div>
                        <span class="text-xs font-semibold text-slate-700">
                            {{ $document->uploadedByUser->name ?? 'Unknown' }}
                        </span>
                        <span class="text-xs text-slate-400">·</span>
                        <span class="text-xs text-slate-400">{{ $document->created_at->diffForHumans() }}</span>

                        {{-- FINAL badge sender line मध्ये --}}
                        @if ($document->is_finalized)
                            <span
                                class="inline-flex items-center gap-1 px-2 py-0.5 bg-emerald-500 text-white text-[10px] font-bold rounded-full">
                                <i class="fa-solid fa-certificate" style="font-size:8px;"></i> FINAL
                            </span>
                        @endif
                    </div>

                    {{-- File bubble - finalized असल्यास green highlight --}}
                    <div
                        class="{{ $document->is_finalized
                            ? 'bg-emerald-50 border-2 border-emerald-400 shadow-sm shadow-emerald-100'
                            : ($isMine
                                ? 'bg-blue-50 border border-blue-200'
                                : 'bg-slate-50 border border-slate-200') }}
                        rounded-2xl px-4 py-3 space-y-2 hover:shadow-sm transition-shadow">

                        <div class="flex items-center gap-3">
                            {{-- File icon - finalized असल्यास checkmark overlay --}}
                            <div
                                class="w-9 h-9 rounded-lg bg-white border border-slate-200 flex items-center justify-center shrink-0 relative">
                                <i class="fa-solid {{ $iconCls }} text-sm"></i>
                                @if ($document->is_finalized)
                                    <span
                                        class="absolute -top-1.5 -right-1.5 w-4 h-4 bg-emerald-500 rounded-full flex items-center justify-center">
                                        <i class="fa-solid fa-check text-white" style="font-size:8px;"></i>
                                    </span>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <a href="{{ route('documents.download', $document) }}"
                                        class="text-sm font-semibold {{ $document->is_finalized ? 'text-emerald-700' : 'text-blue-600' }} hover:underline truncate block">
                                        {{ $document->file_name }}
                                    </a>
                                </div>
                                <p class="text-xs text-slate-400 mt-0.5">
                                    {{ $label }}
                                    &bull; {{ $size }}
                                    &bull; {{ ucfirst(str_replace('_', ' ', $document->type)) }}
                                </p>
                                {{-- Finalized by info --}}
                                @if ($document->is_finalized && $document->finalizedByUser)
                                    <p class="text-xs text-emerald-600 mt-0.5">
                                        <i class="fa-solid fa-user-check text-[10px]"></i>
                                        Finalized by {{ $document->finalizedByUser->name }}
                                        &bull; {{ $document->finalized_at->format('d M Y') }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        @if ($document->description)
                            <p class="text-sm text-slate-600 border-t border-slate-200 pt-2">
                                {{ $document->description }}
                            </p>
                        @endif

                        <div class="flex items-center gap-2 pt-1">
                            <a href="{{ route('documents.download', $document) }}"
                                class="inline-flex items-center gap-1 px-2.5 py-1 bg-white text-blue-600 hover:bg-blue-50 border border-blue-200 rounded-lg text-xs font-medium transition-colors">
                                <i class="fa-solid fa-download text-xs"></i>Download
                            </a>
                            @can('delete', $document)
                                <form method="POST" action="{{ route('documents.destroy', $document) }}" class="inline"
                                    onsubmit="return confirm('Delete this document?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                        class="inline-flex items-center gap-1 px-2.5 py-1 bg-white text-red-600 hover:bg-red-50 border border-red-200 rounded-lg text-xs font-medium transition-colors">
                                        <i class="fa-solid fa-trash text-xs"></i>Delete
                                    </button>
                                </form>
                            @endcan
                        </div>
                    </div>

                </div>
            </div>
        @empty
            <div class="text-center py-10">
                <i class="fa-solid fa-comments text-4xl text-slate-200 mb-3 block"></i>
                <p class="text-sm text-slate-400 font-medium">No documents shared on this ticket yet</p>
            </div>
        @endforelse
    </div>
</div>
