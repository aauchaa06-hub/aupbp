< head>   <link rel="stylesheet" 
href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
</head>

<body onload="window.print(); window.onafterprint = closeWindow;">

<table class="table table-sm table-bordered">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th class="text-center">Foto</th>
                        <th class="text-center">No Anggota</th>
                        <th class="text-center">Nama Lengkap</th>
                        <th class="text-center">Pekerjaan/Instansi</th>
                        <th class="text-center">Tanggal</th>
                        <th class="text-center">Alamat</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($anggota as $d)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="text-center">
                            @if($d->foto)
                                <a href="#" data-toggle="modal" data-target="#viewDetail{{ $d->id_anggota }}">
                                    <img src="{{ asset('uploads/foto/'.$d->foto) }}" width="50px" height="50px" alt="Foto" style="cursor: pointer; object-fit: cover; border-radius: 4px;">
                                </a>
                            @else
                                <div style="width: 50px; height: 50px; background-color: #e9ecef; display: flex; align-items: center; justify-content: center; border-radius: 4px; margin: 0 auto;">
                                    <i class="fa fa-user"></i>
                                </div>
                            @endif
                        </td>
                        <td class="text-center">{{ $d->id_anggota }}</td>
                        <td class="text-center">{{ $d->nama }}</td>
                        <td class="text-center">{{ ($d->pekerjaan ?? '-') . ($d->instansi ? '/' . $d->instansi : '') }}</td>
                        <td class="text-center">
                            {{ $d->tanggal_daftar ? dateID(date('Y-m-d', strtotime($d->tanggal_daftar))) : '-' }}
                        </td>

                        <td class="text-center">{{ $d->alamat ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
                <script>
        function closeWindow() {
            window.close();
        }
    </script>

            </body>
