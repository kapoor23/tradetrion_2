$modalHtml = @'
<div class="modal fade" id="inquiryModal" tabindex="-1" role="dialog" aria-labelledby="inquiryModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="inquiryModalLabel">INQUIRY FORM</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p>Fill your details</p>
        <form action="send_email.php" method="post">
          <div class="form-group">
            <input type="text" class="form-control" name="Name" placeholder="Full Name" required>
          </div>
          <div class="form-group">
            <input type="tel" class="form-control" name="Phone" placeholder="Phone" required>
          </div>
          <div class="form-group">
            <input type="email" class="form-control" name="Email" placeholder="Email" required>
          </div>
          <div class="form-group">
            <input type="text" class="form-control" name="City" placeholder="Current City" required>
          </div>
          <button type="submit" class="btn btn-primary">Submit</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  $('#inquiryModal').modal('show');
});
</script>
'@

$files = Get-ChildItem -Path . -Filter "*.html" -Exclude "index.html"

foreach ($file in $files) {
    $content = Get-Content $file.FullName -Raw
    $newContent = $content -replace '(</footer>\s*<script src="templatemo-606-string-scripts\.js"></script>)', "`$1`n$modalHtml"
    Set-Content -Path $file.FullName -Value $newContent
}
