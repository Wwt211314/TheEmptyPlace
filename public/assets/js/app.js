// 只切换面板，登录和注册仍由各自的表单提交给 PHP。
const authBox = document.getElementById('container');

authBox.querySelectorAll('[data-switch]').forEach(link => {
  link.addEventListener('click', event => {
    event.preventDefault();
    const signup = link.dataset.switch === 'signup';
    authBox.classList.toggle('active', signup);
    history.replaceState(null, '', link.href);
    document.title = (signup ? 'Sign up' : 'Log in') + ' · The Empty Place';
  });
});
