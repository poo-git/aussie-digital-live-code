<div class="content-wrapper stake-main" >
    <section class="content-header stakeHdr clearfix">
        <h1 style="color: white;">
            Staking
        </h1>

        <ol class="breadcrumb">
            <li>
                <a href="/user" class="text-white"><i class="fa fa-dashboard"></i> Home</a>
            </li>
            <li class="text-white">Staking</li>
            <li class="text-white">History</li>
        </ol>
    </section>
    <section class="content">
        <div class="box-body stakeBx">
            <!--<div class="balanceList">
                <ul class="clearfix">
                    <li>
                        <div class="balancehd"><img src="/images/stake/aud-icon.png"> &nbsp; AUD</div>
                        <div class="accountBalanceBx">
                            <div class="balanceAmount">
                                <label>AUD Account Balance</label>
                                <span>2,15,090</span>
                            </div>
                            <div class="tokenBx">
                                <label>This token can be put on stake or claimed</label>
                                <span class="clearfix">
                                	<input type="text" class="claimInp lft" placeholder="Tokens">
                                    <button type="button" name="button" class="claimBtn rgt"><img src="/images/stake/claim-icon.png" alt=""> Claim Tokens</button>
                                </span>
                            </div>
                        </div>
                    </li>
                    <li>
                        <div class="balancehd"><img src="/images/stake/aud-icon.png"> &nbsp; DGP</div>
                        <div class="accountBalanceBx">
                            <div class="balanceAmount">
                                <label>DGP Account Balance</label>
                                <span>6,02,845</span>
                            </div>
                            <div class="tokenBx">
                                <label>This token can be put on stake or claimed</label>
                                <span class="clearfix">
                                	<input type="text" class="claimInp lft" placeholder="Tokens">
                                    <button type="button" name="button" class="claimBtn rgt"><img src="/images/stake/claim-icon.png" alt=""> Claim Tokens</button>
                                </span>
                            </div>
                        </div>
                    </li>
                    <li>
                        <div class="balancehd"><img src="/images/stake/aud-icon.png"> &nbsp; DGP</div>
                        <div class="accountBalanceBx">
                            <div class="balanceAmount">
                                <label>DGR Account Balance</label>
                                <span>3,21,075</span>
                            </div>
                            <div class="tokenBx">
                                <label>This token can be put on stake or claimed</label>
                                <span class="clearfix">
                                	<input type="text" class="claimInp lft" placeholder="Tokens">
                                    <button type="button" name="button" class="claimBtn rgt"><img src="/images/stake/claim-icon.png" alt=""> Claim Tokens</button>
                                </span>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>-->
            <div class="intackingHd clearfix">Staking Transactions
                <span>Show Entries
                	<select name="listmenu" class="filter">
                    	<option>10</option>
                    </select>
                </span>
            </div>
            <div class="stakeTable">
                <table width="100%" cellpadding="0" cellspacing="0" border="0" id="list">
                    <thead>
                    <tr>
                        <th>S.No.</th>
                        <th>Date</th>
                        <th>Claimed Tokens</th>

                        <th>Status</th>
                    </tr>
                    </thead>

                </table>
            </div>


        </div>
    </section>
</div>
<script>
    $(function () {
        $('#list').DataTable({
            lengthMenu: [[5, 10, 25, 50], [5, 10, 25, 50]],
            searching: false,
            processing: true,
            serverSide: true,
            ajax: "<?php echo $this->Url->build(['controller' => 'Stake', 'action' => 'transactionList']); ?>",
            fnDrawCallback: function (settings) {

                if (settings.fnRecordsDisplay() == 0) {
                    const api = new $.fn.dataTable.Api(settings);
                    const pageCount = api.page.info().pages;

                    const wrapper = $('#' + settings.sTableId).closest('.dataTables_wrapper');
                    const pagination = wrapper.find('.dataTables_paginate');
                    const info = wrapper.find('.dataTables_info');
                    const length = wrapper.find('.dataTables_length');

                    pagination.toggle(pageCount > 0);
                    info.toggle(pageCount > 0);
                    length.toggle(pageCount > 0);

                }
            }
        });

    });

</script>
