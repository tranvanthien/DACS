<?php

/**
 * @author dinhhien
 * @copyright 2011
 */

class RightView extends View
{
    public function RightView()
    {
        
        
    }
    
    public function run()
    {
        global $vote;
        
        if($vote != null && sizeof($vote->choices) > 0):
        ?>
        
        <!-- THĂM DÒ Ý KIẾN -->
        <div style="background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 8px; padding: 15px; margin-bottom: 20px;">
            <h5 style="color: #0d3d6e; border-bottom: 2px solid #0d3d6e; padding-bottom: 10px; margin-bottom: 15px;">
                📊 THĂM DÒ Ý KIẾN
            </h5>
            
            <div style="padding: 10px;">
                <div style="font-weight: bold; margin-bottom: 15px; color: #333;">
                    <?php echo $vote->Content; ?>
                </div>
                
                <div style="margin-bottom: 15px;">
                    <?php foreach($vote->choices as $key => $choice): ?>
                    <div style="margin-bottom: 10px;">
                        <label style="display: flex; align-items: center; cursor: pointer;">
                            <input type="radio" name="vote_choice" value="<?php echo $key; ?>" style="margin-right: 8px;">
                            <span><?php echo $choice->Content; ?></span>
                        </label>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <div style="display: flex; gap: 10px;">
                    <button id="voteBtn" onclick="submitVote()" style="background: #0d3d6e; color: white; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer;">
                        Bầu chọn
                    </button>
                    <button id="viewResultBtn" onclick="viewResult()" style="background: #6c757d; color: white; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer;">
                        Kết quả
                    </button>
                </div>
            </div>
        </div>
        
        <script>
        function submitVote() {
            var choice = document.querySelector('input[name="vote_choice"]:checked');
            if (!choice) {
                alert('Bạn phải chọn phương án!');
                return;
            }
            window.location.href = '<?php echo BASE_URL; ?>poll/vote/<?php echo $vote->VoteID; ?>/' + choice.value + '/';
        }
        
        function viewResult() {
            window.location.href = '<?php echo BASE_URL; ?>poll/view-result/<?php echo $vote->VoteID; ?>/';
        }
        </script>
        
        <?php
        endif;
    }
}

?>