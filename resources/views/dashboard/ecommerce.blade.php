@extends('layouts.app')

@section('title', 'Ecommerce Dashboard')

@section('content')
    <x-page-header title="Ecommerce Dashboard" description="Sales, order fulfillment, and product movement overview.">
        <button class="btn btn-outline-primary"><i class="bi bi-cart-check me-1"></i> New Order</button>
    </x-page-header>

    <div class="row g-4 mb-4">
        @foreach ([
            ['label' => 'Gross Sales', 'value' => '$92.6K', 'icon' => 'bi-receipt', 'trend' => '+14.7%'],
            ['label' => 'Orders', 'value' => '2,184', 'icon' => 'bi-box-seam', 'trend' => '+7.9%'],
            ['label' => 'Refunds', 'value' => '$1.2K', 'icon' => 'bi-arrow-counterclockwise', 'trend' => '-2.3%'],
            ['label' => 'AOV', 'value' => '$42.40', 'icon' => 'bi-basket', 'trend' => '+5.6%'],
        ] as $stat)
            <div class="col-sm-6 col-xl-3"><x-stat-card :label="$stat['label']" :value="$stat['value']" :icon="$stat['icon']" :trend="$stat['trend']" /></div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-xl-7">
            <x-section-card title="Order Revenue">
                <div class="chart-box"><canvas id="ecommerceChart"></canvas></div>
            </x-section-card>
        </div>
        <div class="col-xl-5">
            <x-section-card title="Best Selling Products">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <tbody>
                            @foreach ([['Workspace Pro', '$18,240', 'Active'], ['Analytics Add-on', '$12,410', 'Active'], ['Team Seats', '$8,980', 'Pending']] as $product)
                                <tr>
                                    <td class="fw-semibold">{{ $product[0] }}</td>
                                    <td>{{ $product[1] }}</td>
                                    <td><x-status-badge :status="$product[2]" /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-section-card>
        </div>
    </div>
@endsection
