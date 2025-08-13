function performSearch() {
    const keyword = document.getElementById('searchInput').value.trim;
    if (keyword === '') {
        alert('searching: ' + keyword);

    } else {
        alert("Please enter a search keyword.");
        // 在这里添加搜索逻辑
        // 例如，可以使用 AJAX 请求从服务器获取搜索结果
        // 或者在前端过滤现有的卡片数据
    }
}