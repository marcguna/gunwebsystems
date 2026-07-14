<?php
   require_once('./header.blade.php');
   ?>
<div class="master-wrapper-content">
   <div class="ajax-loading-block-window" style="display: none">
      <div class="loading-image">
      </div>
   </div>
   <div class="master-column-wrapper">
      <div class="center-1">
         <div class="page login-page">
            <div class="page-title">
               <h1>Welcome, Please Sign In!</h1>
            </div>
            <div class="page-body">
               <div class="customer-blocks">
                  <div class="returning-wrapper">
                     <div class="title">
                        <strong>Returning Customer</strong>
                     </div>
                     <form action="./login" method="post">
                        <div class="form-fields">
                           <div class="message-error">
                           </div>
                           <div class="inputs">
                              <label for="Email">Email:</label>
                              <input autofocus="autofocus" class="email" data-val="true" data-val-email="Wrong email" data-val-required="Please enter your email" id="Email" name="Email" type="text" value="" />
                              <span class="field-validation-valid" data-valmsg-for="Email" data-valmsg-replace="true"></span>
                           </div>
                           <div class="inputs">
                              <label for="Password">Password:</label>
                              <input class="password" id="Password" name="Password" type="password" />
                              <span class="field-validation-valid" data-valmsg-for="Password" data-valmsg-replace="true"></span>
                           </div>
                           <div class="inputs reversed">
                              <input data-val="true" data-val-required="&#39;Remember Me&#39; must not be empty." id="RememberMe" name="RememberMe" type="checkbox" value="true" /><input name="RememberMe" type="hidden" value="false" />
                              <label for="RememberMe">Remember me?</label>
                              <span class="forgot-password">
                              <a href="./passwordrecovery">Forgot password?</a>
                              </span>
                           </div>
                        </div>
                        <div class="buttons">
                           <input class="button-1 login-button" type="submit" value="Log in" />
                        </div>
                     </form>
                  </div>

               </div>

            </div>
         </div>
      </div>
   </div>
</div>
<?php
   require_once('./footer.blade.php');
   ?>
