import './bootstrap';
import 'bootstrap/dist/js/bootstrap.bundle'

const dropDowns = document.querySelectorAll('.dropdown-btn');

dropDowns.forEach((dropD) => {
    dropD.addEventListener('click',function(e){
        const dropDownMenu = e.target.closest('.dropdown');
        const showDropDownMenu = dropDownMenu.querySelector('.dropdown-menu');
        console.log(showDropDownMenu);
        showDropDownMenu.classList.add('show');
    })

    dropD.addEventListener('mouseenter',function(e){
        const dropDownMenus = document.querySelectorAll('.dropdown-menu');
        dropDownMenus.forEach((dropDownMenu) => {
            if(dropDownMenu.classList.contains('show')){
                dropDownMenu.classList.remove('show');
            }
        });

        const parentElement = e.target.parentElement;
        const dropDownMenu = parentElement.querySelector('.dropdown-menu');
        dropDownMenu.classList.add('show');

        dropDownMenu.addEventListener('mouseleave',function(e){
            const parentElement = e.target.parentElement;
            const dropDownMenu = parentElement.querySelector('.dropdown-menu');
            dropDownMenu.classList.remove('show');
        })
    })
})

// document.addEventListener('click',function(){
//     dropDowns.forEach((dropD) => {
//         const dropDownMenus = document.querySelectorAll('.dropdown-menu');
//         dropDownMenus.forEach((dropDownMenu) => {
//             if(dropDownMenu.classList.contains('show')){
//                 dropDownMenu.classList.remove('show');
//             }
//         });
//     })
// })
