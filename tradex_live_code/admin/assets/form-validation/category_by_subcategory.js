$(document).ready(function(){
	
	$('#selCategory').change(function(){
	  var category_id = $('#selCategory').val();
	  
	  if(category_id != '')
	  {
	   $.ajax({
		url: SITE_URL + 'get_subcategorys_by_categoryid',
		method:"POST",
		data:{category_id:category_id},
		success:function(data)
		{
			
		 $('#selSubCategory').html(data);
		 
		}
	   });
	  }

	 });
	 
	 $('#selCategory11').change(function(){
	  var category_id = $('#selCategory11').val();
	  
	  if(category_id != '')
	  {
	   $.ajax({
		url: SITE_URL + 'get_subcategorys_by_categoryid',
		method:"POST",
		data:{category_id:category_id},
		success:function(data)
		{
			
		 $('#selSubCategory11').html(data);
		 
		}
	   });
	  }

	 });
	
});