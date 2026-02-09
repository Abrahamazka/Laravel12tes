<!doctype html>
<html>
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Zmjjkk</title>
    <link rel="icon" href="https://i.pinimg.com/736x/9d/c7/fc/9dc7fc21e9701853dbcb40640b1bbaf6.jpg"/>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite('resources/css/app.css')

  </head>
  <body class="w-full bg-gray-300">
    <div>
        <div class="bg-slate-800 w-full">
            <a href="{{ route('etalases.index') }}"
            class="inline-flex w-fit items-center justify-center rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 m-8">
            &larr; Kembali ke Daftar Produk
          </a>
        </div>
        <div class="flex justify-center mx-auto max-w-6xl pt-10 px-4 sm:px-6 lg:px-8 gap-6">
            <div class="flex-shrink-0">
                <div class="shadow-lg rounded-lg overflow-hidden bg-white">
                    <img src="{{ asset('/storage/etalases/'.$etalase->image) }}" class="w-96 h-96 object-cover" alt="{{ $etalase->name }}">
                </div>
            </div>
            <div class="flex-1 max-w-md space-y-4">
                <div class="bg-white rounded-lg shadow-lg p-6 border border-gray-200">
                    <h3 class="font-bold text-2xl">{{ $etalase->name }}</h3>
                </div>
                <div class="bg-white rounded-lg shadow-lg p-6 border border-gray-200">
                    <p class="text-green-600 text-xl font-semibold mb-4">{{ "Rp " . number_format($etalase->price,2,',','.') }}</p>
                    <div class="mb-4 text-gray-700 text-sm leading-relaxed">
                        {!! $etalase->description !!}
                    </div>
                    <p class="text-gray-600 font-medium">Stock : {{ $etalase->stock }}</p>
                </div>
            </div>
        </div>
    </div>
  </body>
</html>