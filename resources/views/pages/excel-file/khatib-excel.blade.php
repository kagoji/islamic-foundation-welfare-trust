<!DOCTYPE html>
<html xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office"
  xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv=Content-Type content="text/html; charset=windows-1252">
    <meta name=ProgId content=Excel.Sheet>
    <meta name=Generator content="Microsoft Excel 15">
    <title>Document</title>
</head>

<body>




    <table cellpadding="0" cellspacing="0" style="width: 511px;" class="table QuestionnaireTable">
        <thead>
        <tr>
            <th>#</th>
            <th>Reg.No</th>
            <th>Name</th>
            <th>Mobile</th>
            <th>District</th>
            <th>Reg. Dates</th>
            <th>Monthly Fees.</th>
            <th>Status</th>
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
