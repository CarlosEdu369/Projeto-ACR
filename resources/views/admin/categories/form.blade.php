@php($isEditing = $category !== null)

<form method="POST" action="{{ $isEditing ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="mt-7 grid gap-5 rounded-3xl border border-[#e6e3db] bg-white/80 p-5 sm:p-8">
    @csrf
    @if ($isEditing)
        @method('PUT')
    @endif

    <label class="grid gap-2 text-sm font-medium">Nome da categoria
        <input type="text" name="name" value="{{ old('name', $category?->name) }}" required maxlength="255" class="rounded-xl border border-[#e2dfd6] bg-white px-4 py-3 font-normal outline-none focus:border-[#68705f] focus:ring-2 focus:ring-[#68705f]/15">
        @error('name')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
    </label>

    <label class="grid gap-2 text-sm font-medium">Descrição <span class="font-normal text-[#85877e]">(opcional)</span>
        <textarea name="description" rows="4" class="rounded-xl border border-[#e2dfd6] bg-white px-4 py-3 font-normal outline-none focus:border-[#68705f] focus:ring-2 focus:ring-[#68705f]/15">{{ old('description', $category?->description) }}</textarea>
        @error('description')<span class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror
    </label>

    <div class="flex flex-wrap gap-3 pt-2">
        <button type="submit" class="rounded-full bg-[#303c32] px-6 py-3 text-sm font-medium text-white transition hover:bg-[#465542]">{{ $isEditing ? 'Guardar alterações' : 'Criar categoria' }}</button>
        <a href="{{ route('admin.categories.index') }}" class="rounded-full border border-[#d8d5cc] px-6 py-3 text-sm transition hover:bg-[#f7f5f0]">Cancelar</a>
    </div>
</form>
