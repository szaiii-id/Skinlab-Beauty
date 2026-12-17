<p>Ada pesan kontak baru melalui halaman Hubungi Kami.</p>

<p>
    <strong>Nama:</strong> {{ $contactMessage->name }}<br>
    <strong>Email:</strong> {{ $contactMessage->email }}
    @if ($contactMessage->subject)
        <br><strong>Subjek:</strong> {{ $contactMessage->subject }}
    @endif
</p>

<p><strong>Pesan:</strong></p>
<p>{{ $contactMessage->message }}</p>

<p>
    Balas langsung ke email pengirim atau buka
    <a href="{{ route('admin.messages.index') }}">Kotak Masuk</a> di panel admin.
</p>
