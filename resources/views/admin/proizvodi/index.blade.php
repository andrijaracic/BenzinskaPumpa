@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold text-gray-800">Proizvodi i gorivo</h1>
        <a href="{{ route('proizvodi.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded shadow">
            Dodaj novi proizvod +
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border border-gray-200 rounded-lg shadow">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 border-b text-left text-gray-600">ID</th>
                    <th class="px-4 py-2 border-b text-left text-gray-600">Naziv</th>
                    <th class="px-4 py-2 border-b text-left text-gray-600">Cena</th>
                    <th class="px-4 py-2 border-b text-left text-gray-600">Popust</th>
                    <th class="px-4 py-2 border-b text-left text-gray-600">Akcije</th>
                </tr>
            </thead>
            <tbody>
                @foreach($proizvodi as $proizvod)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2 border-b">{{ $proizvod->id }}</td>
                    <td class="px-4 py-2 border-b">{{ $proizvod->naziv }}</td>
                    <td class="px-4 py-2 border-b">{{ number_format($proizvod->cena, 2, ',', '.') }} RSD</td>
                    <td class="px-4 py-2 border-b">{{ $proizvod->popust_procenat }}%</td>
                    <td class="px-4 py-2 border-b space-x-2">
                        <a href="{{ route('proizvodi.edit', $proizvod->id) }}" class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded">
                            Izmeni
                        </a>
                        <form action="{{ route('proizvodi.destroy', $proizvod->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Da li ste sigurni?')" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">
                                Obriši
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
