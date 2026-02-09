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
  <body>
    @if ($errors->any())
  <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 p-4 text-rose-700">
    <ul class="list-disc pl-5 text-sm">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8 py-8">
  <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="p-6">

      <div class="mb-6">
        <h1 class="text-lg font-semibold text-slate-900">Add Product</h1>
        <p class="text-sm text-slate-500">Isi data produk di bawah ini.</p>
      </div>

      <form action="{{ route('etalases.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf

        <div>
          <label class="block text-sm font-semibold text-slate-700">IMAGE</label>
          <input
            type="file"
            name="image"
            class="mt-2 block w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700
                   file:mr-3 file:rounded-md file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-slate-700
                   hover:file:bg-slate-200
                   focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2
                   @error('image') border-rose-300 ring-1 ring-rose-300 @enderror"
          />

          @error('image')
            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label class="block text-sm font-semibold text-slate-700">TITLE</label>
          <input
            type="text"
            name="name"
            value="{{ old('name') }}"
            placeholder="Masukkan Judul Product"
            class="mt-2 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700
                   placeholder:text-slate-400
                   focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2
                   @error('name') border-rose-300 ring-1 ring-rose-300 @enderror"
          />

          @error('title')
            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label class="block text-sm font-semibold text-slate-700">DESCRIPTION</label>
          <textarea
            name="description"
            rows="5"
            placeholder="Masukkan Description Product"
            class="mt-2 w-full resize-y rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700
                   placeholder:text-slate-400
                   focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2
                   @error('description') border-rose-300 ring-1 ring-rose-300 @enderror"
          >{{ old('description') }}</textarea>

          @error('description')
            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
          @enderror
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
          <div>
            <label class="block text-sm font-semibold text-slate-700">PRICE</label>
            <input
              type="number"
              name="price"
              value="{{ old('price') }}"
              placeholder="Masukkan Harga Product"
              class="mt-2 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700
                     placeholder:text-slate-400
                     focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2
                     @error('price') border-rose-300 ring-1 ring-rose-300 @enderror"
            />

            @error('price')
              <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
            @enderror
          </div>

          <div>
            <label class="block text-sm font-semibold text-slate-700">STOCK</label>
            <input
              type="number"
              name="stock"
              value="{{ old('stock') }}"
              placeholder="Masukkan Stock Product"
              class="mt-2 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700
                     placeholder:text-slate-400
                     focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2
                     @error('stock') border-rose-300 ring-1 ring-rose-300 @enderror"
            />

            @error('stock')
              <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
            @enderror
          </div>
        </div>

        <div class="flex flex-wrap gap-3 pt-2">
          <button
            type="submit"
            class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm
                   hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
            Save
          </button>

          <button
            type="reset"
            class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700
                   hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-300 focus:ring-offset-2">
            Reset
          </button>
        </div>

      </form>
    </div>
  </div>
</div>
<script>
    CKEDITOR.replace('description');
</script>

  </body>
  </html>