function addTask() {

    let title = document.getElementById("taskTitle").value;
    let priority = document.getElementById("taskPriority").value;
    let date = document.getElementById("taskDate").value;

    if (title === "") {
        alert("Please enter task title");
        return;
    }

    let li = document.createElement("li");
    li.innerHTML = `
        <strong>${title}</strong><br>
        Priority: ${priority} <br>
        Due: ${date}
    `;

    document.getElementById("taskList").appendChild(li);

    // Clear fields
    document.getElementById("taskTitle").value = "";
    document.getElementById("taskDate").value = "";
}
