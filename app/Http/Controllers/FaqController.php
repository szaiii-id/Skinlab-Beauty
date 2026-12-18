<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class FaqController extends Controller
{
    /**
     * Public FAQ page. The same Q&A array feeds both the rendered page
     * and the FAQPage JSON-LD, so structured data can never drift from
     * what visitors actually read.
     */
    public function __invoke(): Response
    {
        $faqs = [
            [
                'question' => 'Apakah saya harus punya akun untuk belanja?',
                'answer' => 'Ya. Demi keamanan pesanan dan pelacakan pengiriman, katalog hanya dapat dibuka setelah kamu mendaftar dan memverifikasi email. Pendaftarannya gratis dan hanya perlu satu menit.',
            ],
            [
                'question' => 'Metode pembayaran apa saja yang tersedia?',
                'answer' => 'Kamu dapat membayar online — transfer bank, dompet digital, QRIS, atau kartu — atau memilih bayar di tempat (COD) dan membayar tunai kepada kurir saat paket tiba. Pesanan dengan pembayaran online dikirim setelah pembayaran diterima.',
            ],
            [
                'question' => 'Berapa ongkir dan berapa lama pengirimannya?',
                'answer' => 'Ongkir dihitung saat checkout berdasarkan alamat tujuan dan layanan kurir yang kamu pilih (misalnya JNE, SiCepat, atau AnterAja, selama tersedia untuk alamatmu). Estimasi waktu tiba tampil pada setiap pilihan layanan sebelum kamu membayar.',
            ],
            [
                'question' => 'Bagaimana cara melacak pesanan saya?',
                'answer' => 'Buka halaman Pesanan saat kamu sudah masuk. Setelah pesanan dikirim, nomor resi akan tampil di sana dan dapat kamu gunakan untuk melacak paket. Perubahan status juga kami kabari lewat notifikasi akun.',
            ],
            [
                'question' => 'Bagaimana cara mengajukan pengembalian barang?',
                'answer' => 'Dari detail pesanan yang sudah diterima (status Selesai), pilih ajukan pengembalian lalu ceritakan alasannya. Tim kami meninjau setiap permintaan — keputusan dan catatan admin akan tampil di pesananmu. Pastikan produk dikembalikan dalam kondisi asli.',
            ],
            [
                'question' => 'Apa itu analisis kulit?',
                'answer' => 'Fitur gratis (perlu masuk akun) untuk mengenali tipe dan kondisi kulitmu lewat beberapa pertanyaan singkat. Hasilnya kami pakai untuk menyusun rutinitas pagi dan malam, serta memberi rekomendasi produk yang sesuai di halaman depan.',
            ],
        ];

        return Inertia::render('FAQ', [
            'faqs' => $faqs,
            'seo' => [
                'title' => 'FAQ — SkinLab Beauty',
                'description' => 'Jawaban atas pertanyaan umum tentang akun, pembayaran, ongkir, pelacakan pesanan, pengembalian, dan analisis kulit di SkinLab Beauty.',
                'jsonLd' => [
                    [
                        '@context' => 'https://schema.org',
                        '@type' => 'FAQPage',
                        'mainEntity' => array_map(fn (array $faq) => [
                            '@type' => 'Question',
                            'name' => $faq['question'],
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => $faq['answer'],
                            ],
                        ], $faqs),
                    ],
                ],
            ],
        ]);
    }
}
