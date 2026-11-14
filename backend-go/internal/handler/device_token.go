package handler

import (
	"net/http"
	"strings"

	"github.com/gin-gonic/gin"
	"gorm.io/gorm"
	"gorm.io/gorm/clause"

	"spp-backend/internal/middleware"
	"spp-backend/internal/model"
	"spp-backend/internal/response"
)

// RegisterDeviceToken menyimpan atau memperbarui token FCM milik pengguna
// yang sedang login. Endpoint ini idempoten terhadap nilai token.
func RegisterDeviceToken(db *gorm.DB) gin.HandlerFunc {
	return func(c *gin.Context) {
		user, ok := middleware.CurrentUser(c)
		if !ok {
			response.Error(c, http.StatusUnauthorized,
				response.CodeUnauthenticated, "Sesi tidak valid.")
			return
		}

		var req struct {
			Token    string `json:"token"`
			Platform string `json:"platform"`
		}
		if err := c.ShouldBindJSON(&req); err != nil ||
			strings.TrimSpace(req.Token) == "" {
			response.Error(c, http.StatusBadRequest, "INVALID_REQUEST",
				"Token perangkat wajib diisi.")
			return
		}

		token := model.DeviceToken{
			UserID:   user.UserID,
			Token:    strings.TrimSpace(req.Token),
			Platform: strings.TrimSpace(req.Platform),
		}

		err := db.Clauses(clause.OnConflict{
			Columns:   []clause.Column{{Name: "token"}},
			DoUpdates: clause.AssignmentColumns([]string{"user_id", "platform", "updated_at"}),
		}).Create(&token).Error
		if err != nil {
			response.Error(c, http.StatusInternalServerError,
				response.CodeInternalServerError, "Gagal menyimpan token perangkat.")
			return
		}

		response.Success(c, http.StatusOK, "Token perangkat tersimpan.", gin.H{
			"platform": token.Platform,
		})
	}
}
