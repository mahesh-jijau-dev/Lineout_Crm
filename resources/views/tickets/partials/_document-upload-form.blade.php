{{-- Inline document upload form — styled to match show.blade.php --}}
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="px-6 py-5 border-b border-slate-100 flex items-center gap-2">
        <i class="fa-solid fa-paper-plane text-slate-400 text-sm"></i>
        <h2 class="text-sm font-semibold text-slate-700 uppercase tracking-wide">Send a Document</h2>
    </div>

    <form action="{{ route('tickets.upload-document', $ticket) }}"
          method="POST"
          enctype="multipart/form-data"
          class="p-5 space-y-4">
        @csrf

        {{-- File drop zone --}}
        <div class="space-y-1.5">
            <label class="block text-sm font-semibold text-slate-700">
                Attach file <span class="text-red-500">*</span>
                <span class="text-slate-400 font-normal">(PDF, image, or AutoCAD drawing)</span>
            </label>
            <label id="dropzone-label"
                class="flex flex-col items-center justify-center w-full h-28 bg-slate-50 border-2 border-dashed border-slate-300 rounded-xl cursor-pointer hover:bg-blue-50 hover:border-blue-400 transition-all">
                <i id="dropzone-icon" class="fa-solid fa-cloud-arrow-up text-3xl text-slate-300 mb-1.5"></i>
                <span id="dropzone-text" class="text-sm text-slate-500">Click to select a file</span>
                <span class="text-xs text-slate-400 mt-0.5">JPG, PNG, PDF, DWG, DXF &bull; Max 10 MB</span>
                <input type="file" name="document" id="document" required
                       accept=".pdf,.jpg,.jpeg,.png,.dwg,.dxf"
                       class="hidden">
            </label>
            @error('document')
                <p class="text-xs text-red-600 flex items-center gap-1">
                    <i class="fa-solid fa-circle-exclamation text-xs"></i>{{ $message }}
                </p>
            @enderror
        </div>

        {{-- Note --}}
        <div class="space-y-1.5">
            <label for="description" class="block text-sm font-semibold text-slate-700">
                Note <span class="text-slate-400 font-normal">(optional)</span>
            </label>
            <textarea name="description" id="description" rows="2" maxlength="1000"
                placeholder="Add a note for this file…"
                class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent focus:bg-white transition-all text-slate-800 resize-none"></textarea>
            @error('description')
                <p class="text-xs text-red-600 flex items-center gap-1">
                    <i class="fa-solid fa-circle-exclamation text-xs"></i>{{ $message }}
                </p>
            @enderror
        </div>

        <button type="submit"
            class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl transition-all text-sm font-semibold shadow-sm">
            <i class="fa-solid fa-paper-plane text-xs"></i>Send
        </button>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const input = document.getElementById('document');
        if (!input) return;
        input.addEventListener('change', function () {
            if (!this.files.length) return;
            document.getElementById('dropzone-icon').className =
                'fa-solid fa-file-circle-check text-3xl text-emerald-400 mb-1.5';
            document.getElementById('dropzone-text').textContent = this.files[0].name;
        });
    });
</script>