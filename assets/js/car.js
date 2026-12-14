const list = document.querySelector('#car_images')
const addImage = document.querySelector('#add-image')

let index = +document.querySelector('#widgets-counter').value

addImage.addEventListener('click', () => {
    const prototype = list.dataset.prototype.replace(/__name__/g, index)
    list.insertAdjacentHTML('beforeend', prototype)
    index++
})

list.addEventListener('click', (event) => {
    const button = event.target.closest("button[data-action='delete']")
    if (button) {
        document.querySelector(button.dataset.target).remove()
    }
})
