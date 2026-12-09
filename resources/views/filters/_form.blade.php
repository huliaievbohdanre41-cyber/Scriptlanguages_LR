<div>
    <label for="filter_name">Назва мітки</label><br>
    <input
        type="text"
        id="filter_name"
        name="filter_name"
        maxlength="100"
        value="{{ old('filter_name', $filter->filter_name ?? '') }}"
    >
    @error('filter_name')
    <p class="error">{{ $message }}</p>
    @enderror
</div>
<div style="margin-top: 12px;">
    <label for="filter_description">Опис</label><br>
    <textarea
        id="filter_description"
        name="filter_description"
        rows="3"
    >{{ old('filter_description', $filter->filter_description ?? '') }}</textarea>
    @error('filter_description')
    <p class="error">{{ $message }}</p>
    @enderror
</div>
