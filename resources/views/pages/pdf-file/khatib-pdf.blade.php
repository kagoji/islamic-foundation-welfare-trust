<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Laravel 8 HTML to PDF Example</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css">
</head>

<body class="antialiased container mt-5">

<table class="table" style="margin-right:20px ">
    <thead>
    <tr>
        <th>#</th>
        <th>Reg.No</th>
        <th>Name</th>
        <th>Mobile</th>
        <th>District</th>
        <th>Reg. Dates</th>
        <th>Monthly Fees.</th>
        <th>Status{{count($all_khatib_list)}}</th>
    </tr>
    </thead>
    <tbody>
    @if(isset($all_khatib_list) && count($all_khatib_list)>0)
        <?php $page = isset($_GET['page']) ? ($_GET['page'] - 1) : 0;?>
        @foreach($all_khatib_list as $key => $member)
            <tr>
                <td>{{ ($key+1) }}</td>
                <td>{{ isset($member->member_number)?$member->member_number:'' }}</td>
                <td>{{ isset($member->member_name)?$member->member_name:'' }}</td>
                <td>{{ isset($member->member_mobile_number)?$member->member_mobile_number:'' }}</td>
                <td>{{ isset($member->member_registration_district)?$member->member_registration_district:'' }}</td>
                <td>{{ isset($member->member_registration_date)?$member->member_registration_date:'' }}</td>
                <td>{{ isset($member->member_monthly_fees_amount)?$member->member_monthly_fees_amount:'' }}</td>
                <td>
                    @if ($member->membership_status == 'active')
                        <span class="badge badge-pill btn-success">{{ Str::ucfirst($member->membership_status) }}</span>
                    @else
                        <span class="badge badge-pill btn-warning">{{ Str::ucfirst($member->membership_status) }}</span>
                    @endif
                </td>
            </tr>
        @endforeach
    @else
        <tr>
            <td colspan="10">No data available</td>
        </tr>
    @endif
    </tbody>
</table>
</body>

</html>