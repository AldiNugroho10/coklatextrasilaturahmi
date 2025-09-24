<?php
require_once '../../vendor/autoload.php';  // Pastikan path ini sesuai dengan proyek Anda
require_once '../../config.php';  // Pastikan path ini sesuai dengan proyek Anda
class MidtransPayment
{
    public function __construct()
    {
        // Set API key dan Server Key untuk Midtrans
        \Midtrans\Config::$serverKey = 'SB-Mid-server-H6dMbzIsGOfzuViYdcpf_4Hl';
        \Midtrans\Config::$clientKey = 'SB-Mid-client-PTjtok4sADvLSBet';
        \Midtrans\Config::$isProduction = false;
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;
    }

    // Mendapatkan Snap Token
    public function getSnapToken($transaction_data)
    {
        try {
            return \Midtrans\Snap::getSnapToken($transaction_data);
        } catch (Exception $e) {
            return null;
        }
    }
}

?>
