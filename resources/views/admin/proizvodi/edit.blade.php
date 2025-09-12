@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6 max-w-lg">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Izmeni proizvod</h1>

    <form action="{{ route('proizvodi.update', $proizvod) }}" method="POST" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="naziv">Naziv:</label>
            <input type="text" name="naziv" id="naziv" value="{{ $proizvod->naziv }}" required
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="cena">Cena:</label>
            <input type="number" name="cena" id="cena" value="{{ $proizvod->cena }}" step="0.01" required
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
        </div>

        <div class="mb-4 flex items-center">
            <input type="hidden" name="na_akciji" value="0">
            <input type="checkbox" name="na_akciji" id="na_akciji" value="1" {{ $proizvod->na_akciji ? 'checked' : '' }} class="mr-2 leading-tight">
            <label for="na_akciji" class="text-gray-700 font-bold">Na akciji</label>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="popust_procenat">Popust (%):</label>
            <input type="number" name="popust_procenat" id="popust_procenat" value="{{ $proizvod->popust_procenat }}" step="1" min="0" max="100" {{ $proizvod->na_akciji ? '' : 'disabled' }}
                class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
        </div>

        
        <div class="flex items-center justify-between">
            <button type="submit"
                class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                Sačuvaj izmene
            </button>
        </div>
    </form>
</div>

<script>
    const akcijaCheckbox = document.getElementById('na_akciji');
    const popustInput = document.getElementById('popust_procenat');

    // Omogući unos popusta samo ako je na akciji
    akcijaCheckbox.addEventListener('change', function() {
        popustInput.disabled = !this.checked;
        if(!this.checked) {
            popustInput.value = '';
        }
    });
</script>
@endsection
