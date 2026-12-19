function isNumberKey(evt) {

    var charCode = (evt.which) ? evt.which : evt.keyCode;

    // Allow only numbers (0–9)
    if (charCode >= 48 && charCode <= 57) return true;

    // Allow backspace, tab, delete, arrow keys
    if ([8, 9, 46, 37, 39].includes(charCode)) return true;

    return false;

}


function isAlphabatKey(evt) {

  var charCode = (evt.which) ? evt.which : event.keyCode
  var isnumeric = false;
  if (charCode >= 65 && charCode <= 90)
      isnumeric = true;
  if (charCode == 57)
      isnumeric = true;
  if (charCode == 48)
      isnumeric = true;
  if (charCode == 189)
      isnumeric = true;
  if (charCode == 55)
      isnumeric = true;
  if (charCode == 8)
      isnumeric = true;
  if (charCode == 46)
      isnumeric = true;
  if (charCode == 222)
      isnumeric = true;
  if (charCode == 17)
      isnumeric = false;
  if (charCode == 32)
      isnumeric = true;
  if (charCode == 9)
      isnumeric = true;
  return isnumeric;

}

function clickableTable(event) {
    const row = event.target.closest('tr');
    if (row && row.dataset.url) {
        window.location.href = row.dataset.url;
    }
}

