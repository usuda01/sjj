<form role="search" method="get" id="searchform" class="searchform" action="<?= home_url(); ?>/">
<div>
<label></label>
<input type="text" value="<?php the_search_query(); ?>" name="s" id="s" />
<input type="submit" id="searchsubmit" value="" />
</div>
</form>