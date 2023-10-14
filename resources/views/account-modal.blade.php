<div class="text-center">
  <button type="button" class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#createAccountModal">
    Create Translation Account
  </button>
</div>
<!-- Modal -->
<div class="modal fade" id="createAccountModal" tabindex="-1" aria-labelledby="createAccountModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="createAccountModalLabel">Create Translation Account</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="create-account">
        <div class="modal-body">
            <p>Set your Translation Account Name</p>
            <input id="account-name" type="text" class="form-control" placeholder="Translation Account Name" required>
            <p class="fs-7 mt-2">Once created you will have two access tokens to your account (admin & reviewer) and a hash for public access.</p>
            <p class="fs-7">You can share the hash with anyone that you want to download your translations.<p>
            <div id="account_error" class="alert alert-danger d-none" role="alert">
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Save changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="dataAccountModal" tabindex="-1" aria-labelledby="dataAccountModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="dataAccountModalLabel">Your Translation Account</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
        <div class="modal-body">
            <div class="alert alert-success" role="alert">
                <h4 class="alert-heading">Save the following data!</h4>
                <p>Please, as this service don't use email or password and don't store any personal information from you, to continue the work is needed to copy the following data</p>
                <hr>
                <p class="mb-0">In the future you can create a new translation account.</p>
            </div>
            <p> 
                Public Hash ID
                <br/>
                <span id="account_hash" class="badge bg-secondary"></span>
                <br/>
                <a id="account_url" href="{{route('homepage')}}" class="badge bg-primary overflow-hidden">{{route('homepage')}}</a>
            </p>
            <p>
                Admin Token
                <br/>
                <span id="admin_token" class="badge bg-secondary"></span>
                <br/>
                <a id="account_admin_url" href="{{route('homepage')}}" class="badge bg-primary w-100 overflow-hidden">{{route('homepage')}}</a>
            </p>
        </div>
        <div class="modal-footer">
            <a id="account_admin_url_btn" href="{{route('homepage')}}" class="btn btn-primary">Start translation</a>
        </div>
    </div>
  </div>
</div>