@extends('website.layout')
@section('content')
<!--<script>
    var BASE_URL = '{{url('')}}';</script>
<style>.hide{display: none;}</style>
<script  src="<?= url('public') ?>/intlTelInput/js/intlTelInput.js"></script>
<script  src="<?= url('public') ?>/intlTelInput/js/customTelInput.js"></script>-->
<!--<link rel="stylesheet" href="{{url('public/intlTelInput/css/intlTelInput.css')}}" async>-->
<link href="https://demo.shulesoft.com/public/assets/custom_gante.css" rel="stylesheet">
<link rel="stylesheet" href="https://demo.shulesoft.com/public/assets/css/signature-pad.css">


<main>
    <section class="slice pb-50 bg-gradient-primary">

        <div class="container  pt-lg">
            <div class="col-lg-6">


                <h5 class="h3 display-5 text-white">Account Management</h5>

            </div>
        </div>
    </section>


    <section class="slice slice-lg">
        <div class="container">
            <h3 class="w-500 text-center">Feature Overview Account Management</h3>
            <div class="py-6">
                <div class="row row-grid justify-content-between">

                    <div class="col-lg-6">

                   
                        <ul class="list-display mt-4">
                        <img alt="ShuleSoft school management system, Dar es Salaam, Tanzania, Africa Education Software" data-src="template/assets/img/icons/modules/icon fee.svg" class="img-saturate lozad" style="width: 100px;">

                            <h5 class="mt-4">Fee Management</h5>
                            <li>
                               Define your fees,structure and create installments on how they will be paid.
                            </li>
                            <li>
                                Create fee setup based on student as apply discount, unsubscribe from certain fee.
                            </li>
                            <li>
                               Schedule fee collection dates and due dates with ability to notify parents on payment(unlimited sms reminder).
                            </li>
                            <li>
                                Integrated payment systems with banks parents can pay through their control/invoice number anywhere at any time.
                            </li>

                        </ul>

                    </div>
                    <div class="col-lg-6">
                 
                        <ul class="list-display mt-4">
                        <img alt="ShuleSoft school management system, Dar es Salaam, Tanzania, Africa Education Software" data-src="template/assets/img/icons/modules/icon invoice.svg" class="img-saturate lozad" style="width: 100px;">

                            <h5 class="mt-4">Invoices & Receipts</h5>
                            <li>
                                Print customized receipts on every payment you record.
                            </li>
                            <li>
                                Create Invoice in a single click.Get to send invoice to parents, track your payments and even set reminder on due dates.
                            </li>
                            <li>
                            Get summary of your invoices and payments status.
                            </li>
 
                          

                        </ul>

                    </div>

                </div>
                <div class="row row-grid justify-content-between">

                    <div class="col-lg-6">

                   
                        <ul class="list-display mt-4">
                        <img alt="ShuleSoft school management system, Dar es Salaam, Tanzania, Africa Education Software" data-src="template/assets/img/icons/modules/icon report.svg" class="img-saturate lozad" style="width: 100px;">

                            <h5 class="mt-4">Reports</h5>
                            <li>
                            Generate various daily account reports and easy decision-making.
                            </li>
                            <li>
                               Create Financial statements(income statement, cashflow statement, balance sheet, trial balance).
                            </li>
                            <li>
                                Payment reports(Invoiced payment, non-invoiced payment, advanced payment reports)
                            </li>
                            <li>
                                Balance report(Student balances,expense vs revenue,due amount,cash basis report).
                            </li>
                   

                        </ul>

                    </div>
                    <div class="col-lg-6">
                 
                        <ul class="list-display mt-4">
                        <img alt="ShuleSoft school management system, Dar es Salaam, Tanzania, Africa Education Software" data-src="template/assets/img/icons/modules/icon transaction.svg" class="img-saturate lozad" style="width: 100px;">

                            <h5 class="mt-4">Financial Transactions</h5>
                            <li>
                           Record your daily transactions and easily generate receipts.
                            </li>
                            <li>
                               View your income & expense for all your account.
                            </li>
                            <li>
                               Get to know your current assets,fixed assets,capital,liabilities and much more.
                            </li>
                            <li>
                            Generate daily transactions reports and payments summary
                            </li>
                            <li>
                                Reconcile without limits for every bank statement
                            </li>

                           
                          

                        </ul>

                    </div>

                </div>


                <div class="row row-grid justify-content-between">

<div class="col-lg-6">


    <ul class="list-display mt-4">
    <img alt="ShuleSoft school management system, Dar es Salaam, Tanzania, Africa Education Software" data-src="template/assets/img/icons/modules/icon salary.svg" class="img-saturate lozad" style="width: 100px;">

        <h5 class="mt-4">Payroll Management</h5>
        <li>
            Get statutory reports within seconds eg. NSSF, NHIF, Paye e.t.c
        </li>
        <li>
        Manage staff salaries and income tax deduction, also instantly generate salary slip.
        </li>
        <li>
            Error free calculations(Accurate Reports)
        </li>
        <li>
        View your summary of all the payroll you create.
        </li>
       
        <li>
        Instantly send payment alerts & notifications to employees.
        </li>


    </ul>

</div>

<div class="col-lg-6">


    <ul class="list-display mt-4">
    <img alt="ShuleSoft school management system, Dar es Salaam, Tanzania, Africa Education Software" data-src="template/assets/img/icons/modules/icon inventory.svg" class="img-saturate lozad" style="width: 100px;">

        <h5 class="mt-4">Inventory</h5>
        <li>
        Identify vendors and items which school purchases 
        </li>
        <li>
        Make  purchase either single or multiple items .
        </li>
        <li>
        View stocks movement of the items at the end of the period
        </li>
        <li>
        View your summary of all the inventory items.
        </li>
       
        <li>
        Automation of manual tasks.
        </li>


    </ul>

</div>
</div>
            </div>

        </div>
    </section>


    <section class="slice slice-lg  bg-dark">
        <div class="container">
            <div class="row mb-5 justify-content-center text-center">
                <div class="col-lg-6">

                    <h2 class="text-white mt-4 mb-4">Want to see the modules in action?</h2>
                    <div>
                        <a class="btn  btn-outline-warning mt-3" href="join-now">Join ShuleSoft Now</a>
                    </div>

                </div>



            </div>
    </section>
</main>





@endsection