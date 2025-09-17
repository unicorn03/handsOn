@extends('layouts.main')
@section('title', 'Daftar Buku')
@section('content')
<table>
    <tr>
        <th>Judul Buku</th>
        <th>Pengarang</th>
        <th>Tahun Terbit</th>
    </tr>
    <tr>
        <td>JMK for Life</td>
        <td>Fathur</td>
        <td>2019</td>
    </tr>
    <tr>
        <td>Belajar Laravel</td>
        <td>Dewa</td>
        <td>2020</td>
    </tr>
    <tr>
        <td>Mastering PHP</td>
        <td>Amba</td>
        <td>2021</td>
    </tr>
</table>
@endsection