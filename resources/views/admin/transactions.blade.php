@extends('layouts.admin')
@section('content')
<style>
    #tm_datatable_filter{
        display: none!important;
    }

    td.status_column .pill, .pill.tm_pill {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 2px 19px;
        font-size: 12px;
        line-height: 20px;
        border-radius: 40px;
        width: max-content;
        margin:auto;
    }
    td.status_column .pill svg{
        margin-right: 7px;
    }
    td.status_column .pill.green_pill,
    .pill.tm_pill.green_pill {
        color: var(--green-900, #14532D);
        background: var(--green-100, #DCFCE7);
    }

    td.status_column .pill.green_pill svg circle,
    .pill.tm_pill.green_pill svg circle {
        fill: var(--green-500, #22C55E) !important;
    }

    td.status_column .pill.blue_pill,
    .pill.tm_pill.blue_pill {
        color: #336AEA;
        background: rgba(51, 106, 234, 0.10);
    }

    td.status_column .pill.blue_pill svg circle,
    .pill.tm_pill.blue_pill svg circle {
        fill: #336AEA !important;
    }

    td.status_column .pill.yellow_pill,
    .pill.tm_pill.yellow_pill {
        color: var(--green-900, #14532D);
        background: var(--yellow-100, #FEF9C3);
    }

    td.status_column .pill.yellow_pill svg circle,
    .pill.tm_pill.yellow_pill svg circle {
        fill: var(--yellow-400, #FACC15) !important;
    }
    td.status_column .pill.red_pill,
    .pill.tm_pill.red_pill {
        color: var(--red-900, #CA4949);
        background: var(--red-100, #F7CDCD);
    }

    td.status_column .pill.red_pill svg circle,
    .pill.tm_pill.red_pill svg circle {
        fill: var(--red-500, #FF3636) !important;
    }
    .tm_switchers {
        display: flex;
        align-items: center;
    }

    .tm_switchers .tm_switch {
        cursor: pointer;
        color: #8F92A1;
        font-size: 14px;
        letter-spacing: -0.2px;
        padding: 2px 33px;
        margin-right: 8px;
    }

    .tm_switchers .tm_switch.active {
        color: #FFF;
        font-weight: 500;
        border-radius: 10px;
        background: #336AEA;
    }
    .tm_tabs .tm_tab:not(.active){
        display: none;
    }

</style>
<article>
    <div class="container-fluid">
        <div class="row rental-container" style="flex-direction: column; gap: 16px;">
            <div class="request-box">
                <div class="rental-title-listing rental-box-title">
                    <ul>
                        <li>
                            <h1>Transactions</h1>
                        </li>
                        <div class="tm_switchers" id="tm_switchers">
                            <div class="tm_switch" data-tab="payouts">Payouts</div>
                            <div class="tm_switch" data-tab="transactions">Transactions</div>
                        </div>

                    </ul>
                </div>
                <div class="tm_tabs ">
                    <div class="tm_tab tm_tab_payouts">
                        <div class="rental-box-content">
                            <div class="rental-title-listing box-title d-flex justify-content-between align-items-center">
                                <div class="title-box d-flex align-items-center border-0">
                                    <h1>Payouts</h1>
                                </div>
                            </div>
                        </div>

                        <table class="table-responsive table tm_table" id="tm_datatable" cellspacing="0" cellpadding="0" width="100%">
                            <thead>
                                <tr>
                                    <th>Reference ID</th>
                                    <th>Transfer ID</th>
                                    <th>Amount</th>
                                    <th>Reason</th>
                                    <th>Processed on</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($payouts as $t)
                                <tr class="{{$t->status}}">
                                    <td>{{$t->id}}</td>
                                    <td>{{$t->transfer_id}}</td>
                                    <td>{{$t->amount}}</td>
                                    <td>{{$t->description}}</td>
                                    <td>{{$t->getDate()}}</td>
                                    @php
                                    $c = $t->status;
                                    @endphp
                                    <td class="status_column {{$c}}" data-col_val="{{$c}}">
                                        <div class="pill @if($c=='approved') blue_pill @elseif($c=='completed') green_pill @else red_pill @endif">
                                            <svg width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="4" cy="4" r="4" fill="#22C55E"/></svg>
                                            {{ ucfirst($c) }}
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div>
                    {{--  --}}
                    <div class="tm_tab tm_tab_transactions">
                        
                        <div class="rental-box-content">
                            <div class="rental-title-listing box-title d-flex justify-content-between align-items-center">
                                <div class="title-box d-flex align-items-center border-0">
                                    <h1>Transactions</h1>
                                </div>
                            </div>
                        </div>

                        <table class="table-responsive table tm_table" id="tm_datatable" cellspacing="0" cellpadding="0" width="100%">
                            <thead>
                                <tr>
                                    <th>Reference ID</th>
                                    <th>Transfer ID</th>
                                    <th>Amount</th>
                                    <th>Reason</th>
                                    <th>Processed on</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transactions as $t)
                                <tr class="{{$t->status}}">
                                    <td>{{$t->id}}</td>
                                    <td>{{$t->transfer_id}}</td>
                                    <td>{{$t->amount}}</td>
                                    <td>{{$t->description}}</td>
                                    <td>{{$t->getDate()}}</td>
                                    @php
                                    $c = $t->status;
                                    @endphp
                                    <td class="status_column {{$c}}" data-col_val="{{$c}}">
                                        <div class="pill @if($c=='approved') blue_pill @elseif($c=='completed') green_pill @else red_pill @endif">
                                            <svg width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="4" cy="4" r="4" fill="#22C55E"/></svg>
                                            {{ ucfirst($c) }}
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</article>
<script>
    function update_search(s) {
        var s_in = document.querySelector('#tm_datatable_filter input');
        s_in.value = s;
        s_in.dispatchEvent(new Event('keyup'));
    }
    window.addEventListener('DOMContentLoaded', ()=>{
        for(let i of document.querySelectorAll('.tm_switchers .tm_switch')){
            i.onclick = ()=>{
                for(let j of document.querySelectorAll('.tm_switchers .tm_switch')){
                    j.classList.remove('active');
                }
                i.classList.add('active');
                for(let j of document.querySelectorAll('.tm_tabs .tm_tab')){
                    if(j.classList.contains('tm_tab_'+i.dataset.tab)){
                        j.classList.add('active');
                    }else{
                        j.classList.remove('active');
                    }
                }
                
            }
        }

        document.querySelector('.tm_switchers .tm_switch').click();
    })
</script>
@endsection
