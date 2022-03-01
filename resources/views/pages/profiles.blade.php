@extends('layouts.master')

@section('content')
    <div class="right_col" role="main">
        <div class="x_content">
            <div class="x_panel">
                <div class="x_title">
                    <h2>
                        <i class="fa fa-users"></i>
                        Members
                    </h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <table id="datatable-responsive"
                        class="table jambo_table table-striped table-bordered dt-responsive nowrap" cellspacing="0"
                        width="100%">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Image</th>
                                <th>Type</th>
                                <th>Mobile Number</th>
                                <th>Registration Date</th>
                                <th>Current Masjid Name</th>
                                <th>Monthly Fees.</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @for ($i = 0; $i < 15; $i++)
                                <tr>
                                    <td>{{ $i }}</td>
                                    <td>Tiger</td>
                                    <td>
                                        <img src="https://i.pravatar.cc/50?img=2" alt="">
                                    </td>
                                    <td>Khatib</td>
                                    <td>019224510222</td>
                                    <td>1/12/2022</td>
                                    <td>Bepari Bari Jame Masjid</td>
                                    <td>$320,800</td>
                                    <td>Active</td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn action-btn">
                                                <i class="fa fa-wrench"></i> Action</button>
                                            <button data-toggle="dropdown" class="btn action-btn dropdown-toggle"><span
                                                    class="caret"></span></button>
                                            <ul class="dropdown-menu" role="menu">
                                                <li>
                                                    <a href="#">
                                                        <i class="fa fa-pencil"></i> Edit
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="status-change" data-publish-status="0"
                                                        data-partner-id="1" title="Click for unpublish">
                                                        <i class="fa fa-unlock"></i> Publish
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="status-change" data-publish-status="0"
                                                        data-partner-id="1" title="Click for unpublish">
                                                        <i class="fa fa-unlock"></i> Un Publish
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @endfor
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-md-12">
            </div>
        </div>
    </div>
@endsection
