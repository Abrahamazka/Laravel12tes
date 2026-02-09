<!doctype html>
<html>
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Edit Product - Zmjjkk</title>
    <link rel="icon" href="https://i.pinimg.com/736x/9d/c7/fc/9dc7fc21e9701853dbcb40640b1bbaf6.jpg"/>
    <script src="https://cdn.tailwindcss.com"></script>
    @vite('resources/css/app.css')
  </head>
  <body class="w-full bg-gray-300">
    @if ($errors->any())
  <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 p-4 text-rose-700">
    <ul class="list-disc pl-5 text-sm">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif
    <div>
        <div class="bg-slate-800 w-full">
            <a href="{{ route('etalases.index') }}"
            class="inline-flex w-fit items-center justify-center rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 m-8">
            &larr; Kembali ke Daftar Produk
          </a>
        </div>

        <div class="max-w-4xl mx-auto pt-10 px-4 sm:px-6 lg:px-8 pb-10">
            <div class="bg-white rounded-lg shadow-lg p-8 border border-gray-200">
                <h2 class="text-2xl font-bold mb-6 text-gray-800">Edit Product</h2>
                
                <form action="{{ route('etalases.update', $etalase->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">IMAGE</label>
                        <input type="file" 
                               class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500 p-2.5 @error('image') border-red-500 @enderror" 
                               name="image">
                        
                        @error('image')
                            <div class="mt-2 text-sm text-red-600 bg-red-50 border border-red-200 rounded-lg p-3">
                                {{ $message }}
                            </div>
                        @enderror   
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">TITLE</label>
                        <input type="text" 
                               class="block w-full px-4 py-2.5 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500 @error('title') border-red-500 @enderror" 
                               name="name" 
                               value="{{ $etalase->name }}" 
                               placeholder="Masukkan Judul Product">
                        
                        @error('title')
                            <div class="mt-2 text-sm text-red-600 bg-red-50 border border-red-200 rounded-lg p-3">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">DESCRIPTION</label>
                        <textarea class="block w-full px-4 py-2.5 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500 @error('description') border-red-500 @enderror" 
                                  name="description" 
                                  rows="5" 
                                  placeholder="Masukkan Description Product">{{$etalase->description }}</textarea>
                        
                        @error('description')
                            <div class="mt-2 text-sm text-red-600 bg-red-50 border border-red-200 rounded-lg p-3">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">PRICE</label>
                            <input type="number" 
                                   class="block w-full px-4 py-2.5 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500 @error('price') border-red-500 @enderror" 
                                   name="price" 
                                   value="{{ $etalase->price }}" 
                                   placeholder="Masukkan Harga Product">
                            
                            @error('price')
                                <div class="mt-2 text-sm text-red-600 bg-red-50 border border-red-200 rounded-lg p-3">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">STOCK</label>
                            <input type="number" 
                                   class="block w-full px-4 py-2.5 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500 @error('stock') border-red-500 @enderror" 
                                   name="stock" 
                                   value="{{ $etalase->stock }}" 
                                   placeholder="Masukkan Stock Product">
                            
                            @error('stock')
                                <div class="mt-2 text-sm text-red-600 bg-red-50 border border-red-200 rounded-lg p-3">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit" 
                                class="px-6 py-2.5 bg-emerald-600 text-white font-semibold rounded-lg shadow-sm hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 transition-colors">
                            UPDATE
                        </button>
                        <button type="reset" 
                                class="px-6 py-2.5 bg-yellow-500 text-white font-semibold rounded-lg shadow-sm hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition-colors">
                            RESET
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.ckeditor.com/4.13.1/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace( 'description' );
    </script>
  </body>
</html>