function filterByStatus() {
  var statusFilter = document.getElementById("status-filter").value;
  var rows = document.querySelectorAll("#emp-table tbody tr");

  rows.forEach(function (row) {
    var statusCell = row.querySelector("td:nth-child(9)");
    var status = statusCell.textContent.trim();

    if (statusFilter === "all" || status === statusFilter) {
      row.style.display = "";
    } else {
      row.style.display = "none";
    }
  });
}
