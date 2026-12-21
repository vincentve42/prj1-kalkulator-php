function validateNum()
{
    var validate = document.getElementById("calc").value;
    var count = 0;

    for(var i=0; i<validate.length; i++)
    {
        if(validate[i] == '+' || validate[i] == '-' || validate[i] == '/' || validate[i] == 'X' || validate[i] == '%')
        {
            count++
            if(count > 1)
            {
                
                document.getElementById("calc").value = " ";
            }
            
        }
        if(validate[i] == 'C')
        {
            document.getElementById("calc").value = " ";
        }
        if(validate[i] == '=')
        {
            document.getElementById("calc").value = " ";
        }
    }
    
}

function addToNum(num)
{
   
    document.getElementById("calc").value += num;
    validateNum()
   

}