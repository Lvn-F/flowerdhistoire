<?php

namespace App\Controllers;

use App\Libraries\AiChatService;
use App\Models\ChatMessageModel;

class Chat extends BaseController
{
    private const MAKS_PER_MENIT = 5;

    public function riwayat()
    {
        return $this->response->setJSON(['pesan' => $this->ambil(30)]);
    }

    public function kirim()
    {
        $pesan = $this->request->getPost('pesan');
        $pesan = is_string($pesan) ? trim($pesan) : '';
        if ($pesan === '' || mb_strlen($pesan) > 500) {
            return $this->balas(422, ['error' => 'Pesan wajib diisi, maksimal 500 karakter.']);
        }

        $userId = (int) session('user_id');
        $db     = db_connect();
        $model  = new ChatMessageModel();

        // Kunci per user supaya banyak request bersamaan tidak bisa menembus batas.
        $db->query('SELECT GET_LOCK(?, 5)', ['chat_' . $userId]);
        $jumlah = $model->where('user_id', $userId)->where('peran', 'user')
            ->where('created_at >', date('Y-m-d H:i:s', time() - 60))->countAllResults();
        if ($jumlah < self::MAKS_PER_MENIT) {
            $model->insert(['user_id' => $userId, 'peran' => 'user', 'pesan' => $pesan, 'created_at' => date('Y-m-d H:i:s')]);
        }
        $db->query('SELECT RELEASE_LOCK(?)', ['chat_' . $userId]);

        if ($jumlah >= self::MAKS_PER_MENIT) {
            return $this->balas(429, ['error' => 'Maksimal ' . self::MAKS_PER_MENIT . ' pesan per menit. Tunggu sebentar.']);
        }

        session()->close(); // jangan menahan halaman lain selama menunggu AI

        $riwayat = array_map(
            static fn ($m) => ['role' => $m['peran'] === 'bot' ? 'assistant' : 'user', 'content' => $m['pesan']],
            $this->ambil(6, $userId),
        );
        $jawaban = (new AiChatService())->jawab($riwayat);
        $model->insert(['user_id' => $userId, 'peran' => 'bot', 'pesan' => $jawaban, 'created_at' => date('Y-m-d H:i:s')]);

        return $this->balas(200, ['jawaban' => $jawaban]);
    }

    private function ambil(int $batas, ?int $userId = null): array
    {
        $baris = (new ChatMessageModel())->where('user_id', $userId ?? (int) session('user_id'))
            ->orderBy('id', 'DESC')->findAll($batas);

        return array_reverse($baris);
    }

    private function balas(int $status, array $data)
    {
        return $this->response->setStatusCode($status)->setJSON($data);
    }
}
