function confirmDelete(event, id) {
    const response = confirm("Do you really wanna delete this user ID: " + id + "?");
    
    if (!response) {
        event.preventDefault();
        return false;
    }
    return true;
}