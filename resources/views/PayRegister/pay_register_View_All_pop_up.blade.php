    <!-- Modal for File Upload -->
    <div class="modal fade" id="viewAllModal" tabindex="-1" aria-labelledby="viewAllModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewAllModalLabel">Pay Register Employee Details </h5>
                    <button type="button" class="btn btn-dark" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <!-- File upload form -->
                    <table class="table table-bordered">
                        <tbody>
                            @if (isset($pay_reg_id)) <!-- Check if pay_reg_id is available -->
                                @foreach ($employees as $index => $item)
                                    @if ($item->pay_reg_id == $pay_reg_id) <!-- Check if the pay_reg_id matches -->
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $item->branch_name }}</td>
                                            <td>{{ $item->employee_id }}</td>
                                            <td>{{ json_decode($item->emp_details)->{'Total GROSS'} }}</td>
                                            <td>{{ json_decode($item->emp_details)->{'DEDUCTIONS'} }}</td>
                                            <td>{{ json_decode($item->emp_details)->{'Net SALARY'} }}</td>
                                            <td>
                                                <button class="btn bg-primary" id="ViewAllButton" data-pay_reg_id-id="{{ $item->pay_reg_id }}">
                                                    View All
                                                </button>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="7" class="text-center">No data available for the selected Pay Register ID.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-dark btn-sm" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
