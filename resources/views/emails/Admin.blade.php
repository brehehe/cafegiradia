<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Mediatama(PT Mediatama Kreatif Solusindo)</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Premium Bootstrap 5 Landing Page Template" />
    <meta name="keywords" content="Saas, Software, multi-uses, HTML, Clean, Modern" />
    <meta name="author" content="Shreethemes" />
    <meta name="email" content="support@shreethemes.in" />
    <meta name="website" content="https://shreethemes.in" />
    <meta name="Version" content="v3.8.0" />
    <!-- favicon -->
    <link rel="shortcut icon" href="images/favicon.ico">
    <!-- Font -->
    <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700&display=swap" rel="stylesheet">
    <!-- Main Css -->
    <!-- <link href="css/style.css" rel="stylesheet" type="text/css" /> -->
</head>

<body>
    <!-- Hero Start -->
    <div style="margin-top: 50px;">
        <table cellpadding="0" cellspacing="0"
            style="font-family: Nunito, sans-serif; font-size: 15px; font-weight: 400; max-width: 600px; border: none; margin: 0 auto; border-radius: 6px; overflow: hidden; background-color: #fff; box-shadow: 0 0 3px rgba(60, 72, 88, 0.15);">
            <thead>
                <tr
                    style="background-color: #2f55d4; padding: 3px 0; border: none; line-height: 68px; text-align: center; color: #fff; font-size: 24px; letter-spacing: 1px;">
                    <th scope="col"><img src="{{ asset('assets/images/logo-light.png') }}" style="width: 137px; height: 27px;" alt=""></th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td style="padding: 48px 24px 0; color: #161c2d; font-size: 18px; font-weight: 600;">
                        Dear Mediatama Team,
                    </td>
                </tr>
                <tr>
                    <td style="padding: 15px 24px 15px; color: #8492a6;">
                        Anda mendapatkan order baru untuk pemesanan paket {{ $nama_paket }} (@if ($layanan == 'website') Website @elseif ($layanan == 'desain-grafis') Desain Grafis @elseif ($layanan == 'animasi') Animasi @elseif ($layanan == 'video') Video @endif).
                        Berikut ini adalah data yang anda daftarkan untuk pemasangan paket {{ $nama_paket }} (@if ($layanan == 'website') Website @elseif ($layanan == 'desain-grafis') Desain Grafis @elseif ($layanan == 'animasi') Animasi @elseif ($layanan == 'video') Video @endif).
                    </td>
                </tr>

                <tr>
                    <td style="padding: 15px 24px 15px; color: #8492a6;">
                        <table>
                            <tbody>
                                <tr>
                                    <td>Nama</td>
                                    <td> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: </td>
                                    <td>&nbsp;&nbsp;{{ $nama_depan }} {{ $nama_belakang }}</td>
                                </tr>
                                <tr>
                                    <td>Alamat</td>
                                    <td> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: </td>
                                    <td>&nbsp;&nbsp;{{ $alamat }}</td>
                                </tr>
                                <tr>
                                    <td>Paket</td>
                                    <td> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: </td>
                                    <td>&nbsp;&nbsp;{{ $nama_paket }}</td>
                                </tr>
                                <tr>
                                    <td>Tanggal</td>
                                    <td> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: </td>
                                    <td>&nbsp;&nbsp;{{ $tanggal }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>

                <tr>
                    <td style="padding: 15px 24px 15px; color: #8492a6;">
                        Mohon segera lakukan konfirmasi kepada Bapak/Ibu {{ $nama_depan }} {{ $nama_belakang }} untuk konfirmasi pesanan paket
                        {{ $nama_paket }}.
                    </td>
                </tr>

                <tr>
                    <td style="padding: 15px 24px 0; color: #8492a6;">
                        Terima kasih
                    </td>
                </tr>

                <tr>
                    <td style="padding: 15px 24px 15px; color: #8492a6;">
                        Mediatama <br> Support Team
                    </td>
                </tr>

                <tr>
                    <td style="padding: 16px 8px; color: #8492a6; background-color: #f8f9fc; text-align: center;">
                        <script>
                            document.write(new Date().getFullYear())
                        </script> PT Mediatama Kreatif Solusindo.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    <!-- Hero End -->
</body>

</html>
