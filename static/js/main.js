// 简单的交互
document.addEventListener('DOMContentLoaded', function() {
    // 搜索框回车提交
    const searchInputs = document.querySelectorAll('.search-box input, .hero-search input');
    searchInputs.forEach(input => {
        input.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                this.closest('form').submit();
            }
        });
    });
});
