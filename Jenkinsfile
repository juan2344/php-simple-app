pipeline {
  agent any
  environment {
    IMAGE_NAME = "juanpa234/php-simple-app"
  }
  stages {
    stage('Checkout') {
      steps {
        git branch: 'main', url: 'https://github.com/juan2344/php-simple-app.git'
      }
    }
    stage('Build Docker Image') {
      steps {
        sh 'docker build -t $IMAGE_NAME:latest .'
      }
    }
    stage('Login to DockerHub') {
      steps {
        withCredentials([usernamePassword(credentialsId: 'dockerhub-cred', usernameVariable: 'DOCKER_USER', passwordVariable: 'DOCKER_PASS')]) {
          sh 'echo $DOCKER_PASS | docker login -u $DOCKER_USER --password-stdin'
        }
      }
    }
    stage('Push to DockerHub') {
      steps {
        sh 'docker push $IMAGE_NAME:latest'
      }
    }
  }
  post {
    always {
      echo "=== Limpieza final ==="
      sh 'docker system prune -f || true'
    }
    success {
      echo "Pipeline completado con éxito"
    }
    failure {
      echo "Pipeline falló"
    }
  }
}
