<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pendaftaran - Edukar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        * {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .status-badge {
            display: inline-block;
            padding: 0.375rem 0.875rem;
            border-radius: 0.5rem;
            font-size: 0.813rem;
            font-weight: 600;
        }

        .status-belum {
            background-color: #fef3c7;
            color: #92400e;
        }

        .status-terverifikasi {
            background-color: #d1fae5;
            color: #065f46;
        }

        .status-ditolak {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .table-row:hover {
            background-color: #f9fafb;
        }

        @media (max-width: 768px) {
            .table-container {
                overflow-x: auto;
            }

            .desktop-table {
                display: none;
            }

            .mobile-cards {
                display: block;
            }
        }

        @media (min-width: 769px) {
            .desktop-table {
                display: table;
            }

            .mobile-cards {
                display: none;
            }
        }

        .card-item {
            background: white;
            border-radius: 1rem;
            padding: 1.25rem;
            margin-bottom: 1rem;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
        }

        .card-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid #f3f4f6;
        }

        .card-row:last-child {
            border-bottom: none;
        }

        .card-label {
            font-weight: 600;
            color: #6b7280;
            font-size: 0.813rem;
        }

        .card-value {
            font-weight: 500;
            color: #111827;
            font-size: 0.875rem;
            text-align: right;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-gray-50 via-blue-50 to-gray-100 min-h-screen">

    <x-navbar />

    <div class="pt-32 pb-20 px-4">
        <div class="max-w-6xl mx-auto">
            <!-- Header -->
            <div class="mb-8 text-center">
                <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">Daftar Pendaftar Beasiswa</h1>
                <p class="text-gray-600">Hasil pendaftaran beasiswa mahasiswa</p>
            </div>

            <!-- Table Card -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <!-- Desktop Table View -->
                <div class="table-container desktop-table">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr class="bg-gradient-to-r from-blue-600 to-blue-700">
                                <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">
                                    Nama
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">
                                    Email
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">
                                    No HP
                                </th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-white uppercase tracking-wider">
                                    Semester
                                </th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-white uppercase tracking-wider">
                                    IPK
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider">
                                    Beasiswa
                                </th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-white uppercase tracking-wider">
                                    Status Ajuan
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($data as $item)
                                <tr class="table-row transition-colors duration-150">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-semibold text-gray-900">{{ $item->nama }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-600">{{ $item->email }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-600">{{ $item->no_hp }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                                            {{ $item->semester }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $item->ipk >= 3.5 ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                            {{ number_format($item->ipk, 2) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-semibold {{ $item->beasiswa == 'Akademik' ? 'bg-purple-100 text-purple-800' : 'bg-orange-100 text-orange-800' }}">
                                            {{ $item->beasiswa }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        @php
                                            $statusClass = 'status-belum';
                                            if (stripos($item->status_ajuan, 'terverifikasi') !== false) {
                                                $statusClass = 'status-terverifikasi';
                                            } elseif (stripos($item->status_ajuan, 'ditolak') !== false) {
                                                $statusClass = 'status-ditolak';
                                            }
                                        @endphp
                                        <span class="status-badge {{ $statusClass }}">
                                            {{ $item->status_ajuan }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center justify-center text-gray-500">
                                            <i class="fas fa-inbox text-4xl mb-3"></i>
                                            <p class="text-lg font-semibold">Belum ada pendaftar</p>
                                            <p class="text-sm mt-1">Data pendaftaran beasiswa akan muncul di sini</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Card View -->
                <div class="mobile-cards p-4">
                    @forelse ($data as $item)
                        <div class="card-item">
                            <div class="card-row">
                                <span class="card-label">Nama</span>
                                <span class="card-value font-semibold">{{ $item->nama }}</span>
                            </div>
                            <div class="card-row">
                                <span class="card-label">Email</span>
                                <span class="card-value text-xs">{{ $item->email }}</span>
                            </div>
                            <div class="card-row">
                                <span class="card-label">No HP</span>
                                <span class="card-value">{{ $item->no_hp }}</span>
                            </div>
                            <div class="card-row">
                                <span class="card-label">Semester</span>
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                                    {{ $item->semester }}
                                </span>
                            </div>
                            <div class="card-row">
                                <span class="card-label">IPK</span>
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $item->ipk >= 3.5 ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ number_format($item->ipk, 2) }}
                                </span>
                            </div>
                            <div class="card-row">
                                <span class="card-label">Beasiswa</span>
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-semibold {{ $item->beasiswa == 'Akademik' ? 'bg-purple-100 text-purple-800' : 'bg-orange-100 text-orange-800' }}">
                                    {{ $item->beasiswa }}
                                </span>
                            </div>
                            <div class="card-row">
                                <span class="card-label">Status</span>
                                @php
                                    $statusClass = 'status-belum';
                                    if (stripos($item->status_ajuan, 'terverifikasi') !== false) {
                                        $statusClass = 'status-terverifikasi';
                                    } elseif (stripos($item->status_ajuan, 'ditolak') !== false) {
                                        $statusClass = 'status-ditolak';
                                    }
                                @endphp
                                <span class="status-badge {{ $statusClass }}">
                                    {{ $item->status_ajuan }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="flex flex-col items-center justify-center text-gray-500 py-12">
                            <i class="fas fa-inbox text-4xl mb-3"></i>
                            <p class="text-lg font-semibold">Belum ada pendaftar</p>
                            <p class="text-sm mt-1">Data pendaftaran beasiswa akan muncul di sini</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Footer Info -->
            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600">
                    Total <span class="font-bold text-gray-900">{{ count($data) }}</span> pendaftar beasiswa
                </p>
            </div>
        </div>
    </div>

    <footer class="py-12 px-6 border-t border-gray-100">
        <div class="max-w-6xl mx-auto text-center">
            <p class="text-sm text-gray-500">© 2025 Edukar University</p>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true,
            duration: 1000,
        });
    </script>

</body>

</html>
