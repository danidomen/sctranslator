<div class="modal fade" id="filtersInfoModal" tabindex="-1" aria-labelledby="filtersInfoModalLabel" aria-hidden="true" style="--bs-modal-width:1024px">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="shareAccountModalLabel">Filters information</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
        <div class="modal-body">
            <ul>
              <li><b>All</b>: Get all the terms</li>
            </ul>
            <ul>
              <li><b>Modified (EN vs XX)</b>: This will search for all those terms that, although they already have a value for the specific language, CIG has redefined them in English. For example, when they have made some text dynamic that had remained static and now they have a dynamic field like ~mission(whatever)</li>
            </ul>
            <ul>
              <li><b>Empty (Local XX)</b>: Those that are already filled in English, but are missing in the local global language. That is, when CIG has added new terms.</li>
            </ul>
            <ul>
              <li><b>Pending (Yours)</b>: The ones that are empty in your local translation.</li>
            </ul>
            <ul>
              <li><b>Reviewed</b>: The ones that you fill already in your local translation.</li>
            </ul>
            <div class="alert alert-info">
                <h4 class="alert-heading">TIPS</h4>
                <p>- Filters works with search. You can mix the filters with the search/exclude to refine your searching</p>
                <p>- It is not necessary to fill in all of them, since when you download the INI, download all of them completely, first looking to see if you have a translation, if there is not one, take the one from the local global language, and if there is not one, take the original in English. This always keeps the file complete</p>
                <p>- All the filters & search/exclude also useful when you combine it with the "Download only filtered", since you can generate a partial file with your terms in case you want to combine it with another translation account or another system</p>
            </div>
        </div>
    </div>
  </div>
</div>