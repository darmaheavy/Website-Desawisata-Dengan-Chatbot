@extends('layouts.app')

@section('content')
<style>
  /* Custom styles for container cards and input fields */
  .card-container {
    background-color: #ffffff; /* Solid white background */
    border-radius: 1.5rem; /* More rounded corners for a modern feel */
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.08); /* Slightly softer shadow for elegance */
    transition: transform 0.3s ease, box-shadow 0.3s ease; /* Smooth transition on hover */
    height: 100%; /* Pastikan kontainer mengisi tinggi kolom grid */
    display: flex; /* Untuk flexbox layout di dalamnya */
    flex-direction: column; /* Mengatur item-item di dalamnya secara kolom */
    padding: 2.5rem; /* Meningkatkan padding dalam kontainer */
  }

  .card-container:hover {
    transform: translateY(-8px); /* Sedikit mengangkat lebih tinggi saat hover */
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.12); /* Bayangan lebih jelas saat hover */
  }

  /* Input and textarea styling for better appearance */
  .input-field-modern {
    border: 1px solid #dcdcdc; /* Slightly darker light grey border for clarity */
    border-radius: 0.75rem; /* Rounded input fields */
    padding: 0.9rem 1.2rem; /* Comfortable padding */
    width: 100%;
    font-size: 1rem;
    color: #333333;
    background-color: #f9f9f9; /* Slightly off-white background for inputs */
    transition: all 0.2s ease-in-out;
  }
  .input-field-modern:focus {
    border-color: #007bff; /* Primary blue on focus */
    box-shadow: 0 0 0 4px rgba(0, 123, 255, 0.2); /* Light blue shadow on focus, slightly larger */
    outline: none;
    background-color: #ffffff; /* White background on focus */
  }

  /* Button styling */
  .button-primary-modern {
    background-color: #007bff; /* Primary blue button */
    color: white;
    font-weight: 700; /* Lebih tebal */
    padding: 1rem 2rem; /* Padding lebih besar */
    border-radius: 0.75rem; /* Rounded button */
    transition: background-color 0.2s ease-in-out, transform 0.1s ease-in-out, box-shadow 0.2s ease-in-out;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%; /* Full width */
    font-size: 1.05rem; /* Sedikit lebih besar */
    text-transform: uppercase;
    letter-spacing: 0.05em;
    box-shadow: 0 5px 15px rgba(0, 123, 255, 0.25); /* Bayangan untuk tombol */
  }
  .button-primary-modern:hover {
    background-color: #0056b3; /* Darker blue on hover */
    transform: translateY(-3px); /* Lebih mengangkat saat hover */
    box-shadow: 0 8px 20px rgba(0, 123, 255, 0.35); /* Bayangan lebih kuat saat hover */
  }

  /* Title line accent */
  .title-accent-line {
    width: 3rem; /* Lebar garis */
    height: 0.25rem; /* Ketebalan garis */
    background-color: #007bff; /* Warna garis */
    margin-top: 0.5rem; /* Jarak dari teks */
    border-radius: 9999px; /* Bentuk kapsul */
  }
</style>

<section class="py-20 bg-gradient-to-br from-gray-100 to-white font-poppins min-h-screen flex items-center justify-center">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">

    <div class="text-center mb-16" data-aos="fade-down" data-aos-duration="1000">
      <h1 class="text-4xl md:text-5xl font-extrabold text-gray-800 leading-tight">Hubungi Kami</h1>
      <div class="title-accent-line mx-auto"></div>
      <p class="mt-4 text-gray-600 text-lg max-w-2xl mx-auto">Kami siap mendengar pertanyaan, masukan, atau kolaborasi dari Anda.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-stretch">

      <div class="card-container" data-aos="fade-right" data-aos-duration="1000">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 pb-3 border-b border-gray-200">Info Kontak</h2>
        
        <div class="space-y-7 text-base flex-grow">
          @php
          $kontak = [
            ['icon' => 'fas fa-map-marker-alt', 'title' => 'Alamat', 'value' => 'Jl. Pantai Cemagi No.1, Mengwi, Badung, Bali'],
            ['icon' => 'fas fa-phone-alt', 'title' => 'Telepon', 'value' => '0361-123456'],
            ['icon' => 'fas fa-envelope', 'title' => 'Email', 'value' => 'info@desacemagi.com'],
            ['icon' => 'fas fa-clock', 'title' => 'Jam Operasional', 'value' => 'Senin - Jumat: 08.00 - 16.00 WITA'],
          ];
          @endphp

          @foreach ($kontak as $item)
          <div class="flex items-start gap-4 text-gray-700">
            <div class="flex-shrink-0 text-blue-600 text-2xl mt-0.5">
              <i class="{{ $item['icon'] }}"></i>
            </div>
            <div>
              <h3 class="font-semibold text-lg text-gray-900">{{ $item['title'] }}</h3>
              <p>{{ $item['value'] }}</p>
            </div>
          </div>
          @endforeach
        </div>

        <div class="mt-10 rounded-xl overflow-hidden shadow-md aspect-video border border-gray-200">
          <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3944.016655162871!2d115.100046!3d-8.599072!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd239b97f94fd6d%3A0xd37cb1a657cb1274!2sMengwi%2C%20Kabupaten%20Badung%2C%20Bali!5e0!3m2!1sen!2sid!4v1683700000000"
                  class="w-full h-full border-0" allowfullscreen loading="lazy"
                  referrerpolicy="no-referrer-when-downgrade"></iframe>
          <div class="text-center p-3 bg-gray-50 border-t border-gray-200">
            <a href="https://www.google.com/maps/place/Jl.+Pantai+Cemagi+No.1,+Mengwi,+Badung,+Bali" target="_blank" class="text-blue-600 hover:text-blue-800 transition text-sm font-medium">Lihat peta lebih besar</a>
          </div>
        </div>
      </div>

      <div class="card-container" data-aos="fade-left" data-aos-duration="1000">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 pb-3 border-b border-gray-200">Kirim Pesan</h2>

        @if(session('success'))
        <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative" role="alert">
          <strong class="font-bold">Berhasil!</strong>
          <span class="block sm:inline">{{ session('success') }}</span>
          <span class="absolute top-0 bottom-0 right-0 px-4 py-3 cursor-pointer" onclick="this.parentElement.style.display='none';">
            <svg class="fill-current h-6 w-6 text-green-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><title>Close</title><path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 2.65a1.2 1.2 0 1 1-1.697-1.697L8.303 10l-2.651-2.651a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-2.651a1.2 1.2 0 1 1 1.697 1.697L11.697 10l2.651 2.651a1.2 1.2 0 0 1 0 1.698z"/></svg>
          </span>
        </div>
        @endif

        <form method="POST" action="{{ route('contact.store') }}" class="space-y-5 flex-grow flex flex-col justify-between">
          @csrf
          <div class="space-y-4">
            <div>
              <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
              <input type="text" id="name" name="name" value="{{ old('name') }}" required
                class="input-field-modern"
                placeholder="Masukkan nama lengkap Anda" />
              @error('name')
              <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
              @enderror
            </div>

            <div>
              <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Alamat Email</label>
              <input type="email" id="email" name="email" value="{{ old('email') }}" required
                class="input-field-modern"
                placeholder="contoh@email.com" />
              @error('email')
              <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
              @enderror
            </div>

            <div>
              <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">Subjek Pesan</label>
              <input type="text" id="subject" name="subject" value="{{ old('subject') }}"
                class="input-field-modern"
                placeholder="Subjek pesan Anda" />
              @error('subject')
              <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
              @enderror
            </div>

            <div>
              <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Pesan Anda</label>
              <textarea id="message" name="message" rows="5" required
                class="input-field-modern"
                placeholder="Tulis pesan Anda di sini..."></textarea>
              @error('message')
              <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
              @enderror
            </div>
          </div>

          <div class="pt-3">
            <button type="submit" class="button-primary-modern">
              <i class="fas fa-paper-plane mr-2"></i> Kirim Pesan
            </button>
          </div>
        </form>
        
        {{-- Bagian "Ikuti Kami" (Social Media) telah dihapus --}}

      </div>

    </div>
  </div>
</section>
@endsection