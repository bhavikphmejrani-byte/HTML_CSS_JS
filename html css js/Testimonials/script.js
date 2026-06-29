(function(){
    const customerImage = document.querySelector('#customer-img')
    const customerName = document.querySelector('#customer-name')
    const customerText = document.querySelector('#customer-text')

    const btn = document.querySelectorAll('.btn')

    let index = 0
    const customers = []

    function Customer(img, name, text){
        this.img = img
        this.name = name
        this.text = text
    }

    function createCustomer(img, name, text){
        let Img = `./img/${img}.jpg`
        let customer = new Customer(Img, name, text)

        customers.push(customer)
    }

    createCustomer(0, 'Harsh', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Molestias cumque illum omnis minima a voluptates ipsum, unde officia quos debitis?')
    createCustomer(1, 'Rita', 'Lorem ivrebtwadbaevreqvrepsum dolor sit amet consectetur, adipisicing elit. Molestias cumque illum omnis minima a voluptates ipsum, unde officia quos debitis?')
    createCustomer(2, 'Hardik', 'LorwvcwdvcACacdaCwcWWEVCRWEVFVWRVEQBARBARWBem ipsum dolor sit amet consectetur, adipisicing elit. Molestias cumque illum omnis minima a voluptates ipsum, unde officia quos debitis?')
    createCustomer(3, 'Rohini', 'Lorem ipsum dolor sit aVRWVAERVGWREGFQ3GF3RGF  GF  GF  423GF42F24RD3QTGF4GV454Q2   WF  3RWF34FFGmet consectetur, adipisicing elit. Molestias cumque illum omnis minima a voluptates ipsum, unde officia quos debitis?')
    createCustomer(4, 'Meet', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Molestias cumque illumRQGFQ34G4Q3GQT4GTQ35G3GQBHTHBETHQEGQ53EGH5EGET omnis minima a voluptates ipsum, unde officia quos debitis?')

    btn.forEach(function(button){
        button.addEventListener('click', function(e){
            if(e.target.parentElement.classList.contains('prevBtn')){
                if(index === 0){
                    index = customers.length
                }
                index--
                customerImage.src = customers[index].img
                customerName.textContent = customers[index].name
                customerText.textContent = customers[index].text
            }

            if(e.target.parentElement.classList.contains('nextBtn')){
                index++
                if(index === customers.length){
                    index = 0
                }
                
                customerImage.src = customers[index].img
                customerName.textContent = customers[index].name
                customerText.textContent = customers[index].text
            }
        })
    })

})()