<div>
    {{-- A good traveler has no fixed plans and is not intent upon arriving. --}}
    <select class="form-control" wire:model="category_id">
        <option value=" ">All</option>
        <option value="0">Uncategorized</option>
        @foreach ($kategori as $item)
            <option value="{{ $item->id }}">{{ $item->nama_kategori }}</option>
        @endforeach
    </select>
</div>
