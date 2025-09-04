<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
            {{ __('Transaction History') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm dark:bg-gray-800 sm:rounded-lg">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="flex items-center">
                                    <x-text-input id="search-input" name="search" type="text" placeholder="Search Nama" class="block w-52 m-3" />
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-hover scroll-horizontal-vertical w-100" id="crudTable">
                                       <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Nama Pemesan</th>
                                                <th>Tanggal Checkout</th>
                                                <th>Total Price</th>
                                                <th>Alamat</th>
                                                <th>No Telepon</th>
                                                <th>Catatan</th>
                                                <th>Status Transaction</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                      <tbody id="transaction-table-body">
                                        @foreach ($query as $key => $transaction)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td>{{ $transaction->first_name }} {{ $transaction->last_name }}</td>
                                                <td>{{ \Carbon\Carbon::parse($transaction->created_at)->format('d M Y H:i:s') }}</td>
                                                <td>Rp.{{ number_format($transaction->total_price) }}</td>
                                                <td>{{ $transaction->address }}</td>
                                                <td>{{ $transaction->phone }}</td>
                                                <td>{{ $transaction->notes }}</td>
                                                <td>
                                                    @php
                                                        $status = $transaction->transaction_status;
                                                        $badgeColor = match ($status) {
                                                            'pending' => 'bg-yellow-500',
                                                            'failed' => 'bg-red-500',
                                                            'completed' => 'bg-green-500',
                                                            default => 'bg-gray-500'
                                                        };
                                                    @endphp

                                                    <span class="px-2 inline-flex leading-5 text-base font-semibold rounded-full {{ $badgeColor }} text-white">
                                                        {{ $status }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <a href="{{ route('transaction.edit', $transaction->id) }}" class="mb-1 mr-1 btn btn-primary">Edit</a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                    {{$query->links()}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        $('#search-input').on('keyup', function () {
            let keyword = $(this).val();

            $.ajax({
                url: "{{ route('transaction') }}",
                method: 'GET',
                data: { search: keyword },
                success: function (data) {
                    $('#transaction-table-body').html(data);
                }
            });
        });

        // Cegah form disubmit saat tekan enter
        $('form').on('submit', function(e) {
            e.preventDefault();
        });
    });
</script>


</x-app-layout>

