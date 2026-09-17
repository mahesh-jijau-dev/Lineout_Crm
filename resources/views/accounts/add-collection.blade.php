@extends('layouts.app')

@section('title', 'Add Collection')
@section('page-title', 'Record Payment Collection')

@section('content')
<div class="w-full max-w-5xl mx-auto bg-white rounded-2xl shadow-xl border border-slate-200 p-6">
    <form method="POST" action="{{ route('accounts.store-collection', $account) }}" class="space-y-6">
        @csrf

        <div class="bg-slate-50 p-4 rounded-xl mb-6 border border-slate-200">
            <p class="text-sm text-slate-500">Lead</p>
            <p class="text-lg font-semibold text-slate-900">{{ $account->lead->name }}</p>
            <p class="text-sm text-slate-600 mt-2">Remaining Amount: <span class="font-bold text-danger-600">₹{{ number_format($account->remaining_amount, 2) }}</span></p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Payment Amount *</label>
                <input type="number" name="amount" step="0.01" max="{{ $account->remaining_amount }}" required 
                    class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all @error('amount') border-danger-500 @enderror"
                    placeholder="Max: ₹{{ number_format($account->remaining_amount, 2) }}">
                @error('amount') <p class="text-danger-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Payment Date *</label>
                <input type="date" name="payment_date" value="{{ old('payment_date', now()->format('Y-m-d')) }}" required 
                    class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all @error('payment_date') border-danger-500 @enderror">
                @error('payment_date') <p class="text-danger-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-2">Payment Method *</label>
                <select name="payment_method" required 
                    class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all @error('payment_method') border-danger-500 @enderror">
                    <option value="">Select Method</option>
                    <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                    <option value="online" {{ old('payment_method') == 'online' ? 'selected' : '' }}>Online Transfer</option>
                    <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                    <option value="cheque" {{ old('payment_method') == 'cheque' ? 'selected' : '' }}>Cheque</option>
                </select>
                @error('payment_method') <p class="text-danger-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div id="transactionField" class="md:col-span-2 hidden">
                <label class="block text-sm font-medium text-slate-700 mb-2">Transaction ID / Reference</label>
                <input type="text" name="transaction_id" value="{{ old('transaction_id') }}" 
                    class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all">
            </div>

            <div id="chequeField" class="md:col-span-2 hidden">
                <label class="block text-sm font-medium text-slate-700 mb-2">Cheque Number</label>
                <input type="text" name="cheque_number" value="{{ old('cheque_number') }}" 
                    class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-2">Notes</label>
                <textarea name="notes" rows="3" class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all">{{ old('notes') }}</textarea>
            </div>
        </div>

        <div class="flex gap-4 pt-4">
            <button type="submit" class="px-6 py-3 bg-success-600 text-white rounded-xl hover:bg-success-700 transition-all font-medium shadow-md">
                Record Payment
            </button>
            <a href="{{ route('accounts.show', $account) }}" class="px-6 py-3 bg-slate-300 text-slate-700 rounded-xl hover:bg-slate-400 transition-all font-medium">
                Cancel
            </a>
        </div>
    </form>
</div>

<script>
    document.querySelector('select[name="payment_method"]').addEventListener('change', function() {
        document.getElementById('transactionField').classList.toggle('hidden', this.value !== 'online' && this.value !== 'bank_transfer');
        document.getElementById('chequeField').classList.toggle('hidden', this.value !== 'cheque');
    });
    // Trigger on page load if value already set
    document.querySelector('select[name="payment_method"]').dispatchEvent(new Event('change'));
</script>
@endsection