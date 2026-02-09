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

<header class="bg-slate-800 text-white">
  <nav aria-label="Global" class="mx-auto flex max-w-6xl items-center justify-between px-4 p-3 lg:px-8">
    <div class="flex lg:flex-1">
      <a href="#" class="-m-1.5 p-1.5">
        <img src="https://i.pinimg.com/736x/7b/95/44/7b9544a5eff9c7adabb2cb271acceb60.jpg" alt="" class="h-11 w-auto rounded-lg" />
      </a>
    </div>
    <el-popover-group class="hidden lg:flex lg:gap-x-12">
      <a href="#" class="text-sm/6 font-semibold text-white">Produk</a>
      <a href="#" class="text-sm/6 font-semibold text-white">Profil</a>
      <a href="#" class="text-sm/6 font-semibold text-white">Dimana</a>
      <a href="#" class="text-sm/6 font-semibold text-white">Tentang</a>
    </el-popover-group>
  </nav>    
</header>



<body class="w-full bg-gray-300 ">
   <h3 class="text-3xl font-semibold text-center p-8 font-mono">Galeri Kara</h3>
  <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-6">

    
    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
      <div class="p-5">
        
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
          <div>
            <h1 class="text-lg font-semibold text-slate-900">Foto</h1>
            <p class="text-sm text-slate-500">Semua ss mungkin akan ada disini</p>
          </div>
          
          <a href="{{ route('etalases.create') }}"
          class="inline-flex w-fit items-center justify-center rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
          + Tambah foto
        </a>
      </div>
      
      <div class="my-5 h-px bg-slate-200"></div>
      
      @forelse ($etalases as $etalase)
      
      @empty
      <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
        Foto belum ada.
      </div>
      @endforelse
      
      @if($etalases->count())
      <div class="hidden sm:block">
        <div class="overflow-hidden rounded-xl border border-slate-200">
          <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
              <thead class="bg-slate-50">
                <tr>
                  <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Image</th>
                  <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Name</th>
                  <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Price</th>
                  <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-600">Stock</th>
                  <th class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wide text-slate-600" style="width: 20%">Actions</th>
                </tr>
              </thead>
              
              <tbody class="divide-y divide-slate-200 bg-white">
                @foreach ($etalases as $etalase)
                <tr class="hover:bg-slate-50">
                  <td class="px-4 py-3">
                    <img
                    src="{{ asset('/storage/etalases/'.$etalase->image) }}"
                    alt="{{ $etalase->name }}"
                    class="h-14 w-20 rounded-lg object-cover ring-1 ring-slate-200"
                    />
                  </td>
                  
                  <td class="px-4 py-3">
                    <p class="max-w-[320px] truncate text-sm font-semibold text-slate-900">
                      {{ $etalase->name }}
                    </p>
                  </td>
                  
                  <td class="px-4 py-3 text-sm text-slate-700">
                    {{ "Rp " . number_format($etalase->price,2,',','.') }}
                  </td>
                  
                  <td class="px-4 py-3">
                    <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">
                      {{ $etalase->stock }}
                    </span>
                  </td>
                  
                  <td class="px-4 py-3 text-center">
                    <div class="inline-flex items-center gap-2">
                      <a href="{{ route('etalases.show', $etalase->id) }}"
                      class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                      Show
                    </a>
                    
                    <a href="{{ route('etalases.edit', $etalase->id) }}"
                    class="inline-flex items-center rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-indigo-700">
                    Edit
                        </a>

                        <form onsubmit="return confirm('Apakah Anda Yakin ?');"
                        action="{{ route('etalases.destroy', $etalase->id) }}"
                        method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                        class="inline-flex items-center rounded-lg bg-rose-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-rose-700">
                        Hapus
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
      
      <div class="mt-4">
        {{ $etalases->links() }}
      </div>
    </div>
    @endif
    
  </div>
  </div>
</div>

  </body>
</html>

