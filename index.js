//Javascript Promise & Async function

// Promise ?

const goToFoodShop = function (shopName) {
  return new Promise((resolve, reject) => {
    //task which can take some minute
    let drivingSafely = true;
    if (drivingSafely) {
      setTimeout(() => {
        resolve("Arrived to " + shopName + " safely");
      }, 1000);
    } else {
      reject("Not Arrived to shop");
    }
  });
};

const foodOrder = function (menu) {
  return new Promise((resolve, reject) => {
    let orderDone = true;

    if (orderDone) {
      setTimeout(() => {
        resolve(menu);
      }, 3000);
    } else {
      reject("order failed");
    }
  });
};

async function runPromises() {
  try {
    let result = await goToFoodShop("KFC");
    console.log(result);
    let result2 = await foodOrder("cola");
    console.log(result2);
  } catch (e) {
    console.log(e);
  }
}

runPromises();

// async function getTodos() {
//   let response = await fetch("https://jsonplaceholder.typicode.com/todos");
//   let data = await response.json();
//   console.log(data);
// }

// getTodos();
