<?php
require_once __DIR__ . '/../config/midtrans.php';

function midtrans_kirim($metode, $alamat, $data = null){
    $ch = curl_init(MIDTRANS_URL . $alamat);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 20);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Accept: application/json',
        'Content-Type: application/json',
        'Authorization: Basic ' . base64_encode(MIDTRANS_SERVER_KEY . ':')
    ));

    if($metode == 'POST'){
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    }

    $hasil = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);

    if($hasil === false){
        return array('status_code' => '0', 'status_message' => 'Tidak bisa terhubung ke Midtrans (' . $error . ')');
    }
    return json_decode($hasil, true);
}

function midtrans_charge($orderid, $total, $metode, $namaitem, $nama, $email){
    $data = array(
        'transaction_details' => array('order_id' => $orderid, 'gross_amount' => $total),
        'item_details' => array(array('id' => 'item', 'price' => $total, 'quantity' => 1, 'name' => substr($namaitem, 0, 50))),
        'customer_details' => array('first_name' => $nama, 'email' => $email)
    );

    if($metode == 'QRIS'){
        $data['payment_type'] = 'gopay';
    } else {
        $data['payment_type'] = 'bank_transfer';
        $data['bank_transfer'] = array('bank' => 'bca');
    }

    return midtrans_kirim('POST', '/v2/charge', $data);
}

?>