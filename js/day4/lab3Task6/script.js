 function processArray(arr, fun) {
      for (var i = 0; i < arr.length; i++) {
        fun(arr[i]);
      }
    }
    function square(num) {
      document.write(Math.pow(num, 2) + "<br>");
    }
    var numbers = [1, 2, 3, 4, 5];
    processArray(numbers, square);